<?php

namespace EducationEventsManager\Modifiers;

use Closure;
use EducationEventsManager\HooksRegistrar\Hookable;
use WpService\Contracts\AddFilter;
use WpService\Contracts\GetPostMeta;
use WpService\Contracts\GetTerm;
use WpService\Contracts\GetTermMeta;
use WpService\Contracts\WpGetAttachmentUrl;

/**
 * Makes the ACF fields in the REST output easier to read.
 *
 * Only the plugin's own fields are kept, under names that say what they
 * hold (targetGroups rather than schoolForm). Terms are given with id, slug
 * and name in the order they were chosen, organizers also with their contact
 * details (the same fields as in api-event-manager), select values get their label next
 * to them, the address keeps only address and coordinates, and empty values
 * are null. The stored field names are unchanged, so writing through the REST
 * API still uses them.
 */
class FormatRestOutput implements Hookable
{
    private const FIELD_KEY_PREFIX = 'field_iem_';

    private const OUTPUT_NAMES = array(
        'organization'        => 'organizers',
        'schoolForm'          => 'targetGroups',
        'audienceNote'        => 'targetGroupComment',
        'staffRole'           => 'staffRoles',
        'subject'             => 'subjects',
        'label'               => 'labels',
        'attendancemode'      => 'attendanceMode',
        'onlineAttendenceUrl' => 'onlineUrl',
        'url'                 => 'externalUrl',
        'pricesList'          => 'prices',
        'availableFrom'       => 'runsFrom',
        'availableUntil'      => 'runsUntil',
    );

    private const ORGANIZATION_FIELDS = array('address', 'url', 'email', 'telephone', 'contact');

    private Closure $getField;

    public function __construct(
        private AddFilter&GetTerm&GetTermMeta&WpGetAttachmentUrl&GetPostMeta $wpService,
        private string $postType,
        ?Closure $getField = null
    ) {
        $this->getField = $getField ?? static fn (string $key): mixed => function_exists('acf_get_field') ? acf_get_field($key) : false;
    }

    public function addHooks(): void
    {
        $this->wpService->addFilter('rest_prepare_' . $this->postType, array($this, 'format'), 30, 1);
    }

    public function format(mixed $response): mixed
    {
        if (!$response instanceof \WP_HTTP_Response || !is_array($response->data['acf'] ?? null)) {
            return $response;
        }

        $formatted = array();

        foreach ($response->data['acf'] as $name => $value) {
            $field = ($this->getField)((string) $name);

            if (!is_array($field) || !str_starts_with((string) ($field['key'] ?? ''), self::FIELD_KEY_PREFIX)) {
                continue;
            }

            $formatted[self::OUTPUT_NAMES[$name] ?? $name] = $this->emptyToNull($this->formatValue($field, $value));
        }

        $response->data['acf'] = $formatted;

        return $response;
    }

    private function formatValue(array $field, mixed $value): mixed
    {
        return match ($field['type'] ?? '') {
            'taxonomy' => $this->isSingleTerm($field)
                ? ($this->formatTerms($value, (string) ($field['taxonomy'] ?? ''))[0] ?? null)
                : $this->formatTerms($value, (string) ($field['taxonomy'] ?? '')),
            'repeater'   => $this->renameKeys($this->formatRows($field, $value)),
            'google_map' => $this->formatAddress($value),
            'gallery' => $this->formatImages($value),
            default      => $value,
        };
    }

    private function isSingleTerm(array $field): bool
    {
        return in_array($field['field_type'] ?? '', array('radio', 'select'), true);
    }

    /**
     * @return array<array<string, mixed>>|null
     */
    private function formatTerms(mixed $value, string $taxonomy): ?array
    {
        if ($value === null || $value === false || $value === '') {
            return null;
        }

        $terms = array();

        foreach (is_array($value) && !isset($value['term_id']) ? $value : array($value) as $item) {
            $term = $this->toTerm($item, $taxonomy);

            if ($term !== null) {
                $terms[] = $this->formatTerm($term, $taxonomy);
            }
        }

        return $terms;
    }

    /**
     * @return array<string, mixed>
     */
    private function formatTerm(\WP_Term $term, string $taxonomy): array
    {
        $formatted = array('id' => $term->term_id, 'slug' => $term->slug, 'name' => $term->name);

        if ($taxonomy !== 'organization') {
            return $formatted;
        }

        foreach (self::ORGANIZATION_FIELDS as $key) {
            $value           = $this->wpService->getTermMeta($term->term_id, $key, true);
            $formatted[$key] = is_string($value) && $value !== '' ? $value : null;
        }

        return $formatted;
    }

    private function toTerm(mixed $item, string $taxonomy): ?\WP_Term
    {
        if ($item instanceof \WP_Term) {
            return $item;
        }

        $id   = is_array($item) || is_object($item) ? (int) ((array) $item)['term_id'] : (int) $item;
        $term = $id > 0 ? $this->wpService->getTerm($id, $taxonomy) : null;

        return $term instanceof \WP_Term ? $term : null;
    }

    /**
     * Adds the label of each select sub field, e.g. unitLabel next to unit.
     */
    private function formatRows(array $field, mixed $rows): mixed
    {
        if (!is_array($rows)) {
            return $rows;
        }

        foreach ($field['sub_fields'] ?? array() as $subField) {
            if (($subField['type'] ?? '') !== 'select' || !is_array($subField['choices'] ?? null)) {
                continue;
            }

            $name = (string) $subField['name'];

            foreach ($rows as $index => $row) {
                if (is_array($row) && is_scalar($row[$name] ?? null)) {
                    $rows[$index] = $this->insertAfter($row, $name, $name . 'Label', $subField['choices'][$row[$name]] ?? null);
                }
            }
        }

        return $rows;
    }

    /**
     * @return array<array{id: int, url: string, alt: ?string}>|null
     */
    private function formatImages(mixed $value): ?array
    {
        if (!is_array($value)) {
            return null;
        }

        $images = array();

        foreach ($value as $item) {
            $id  = is_array($item) ? (int) ($item['ID'] ?? $item['id'] ?? 0) : (int) $item;
            $url = $id > 0 ? $this->wpService->wpGetAttachmentUrl($id) : false;

            if (is_string($url)) {
                $alt      = $this->wpService->getPostMeta($id, '_wp_attachment_image_alt', true);
                $images[] = array('id' => $id, 'url' => $url, 'alt' => is_string($alt) && $alt !== '' ? $alt : null);
            }
        }

        return $images;
    }

    /**
     * @return array{address: mixed, lat: mixed, lng: mixed}|null
     */
    private function formatAddress(mixed $value): ?array
    {
        if (!is_array($value)) {
            return null;
        }

        return array(
            'address' => $value['address'] ?? null,
            'lat'     => $value['lat'] ?? null,
            'lng'     => $value['lng'] ?? null,
        );
    }

    private function renameKeys(mixed $rows): mixed
    {
        if (!is_array($rows)) {
            return $rows;
        }

        return array_map(
            static fn ($row) => is_array($row)
                ? array_combine(array_map(static fn ($key) => self::OUTPUT_NAMES[$key] ?? $key, array_keys($row)), $row)
                : $row,
            $rows
        );
    }

    private function insertAfter(array $row, string $after, string $key, mixed $value): array
    {
        $position = array_search($after, array_keys($row), true) + 1;

        return array_slice($row, 0, $position, true) + array($key => $value) + array_slice($row, $position, null, true);
    }

    private function emptyToNull(mixed $value): mixed
    {
        if ($value === '' || $value === array()) {
            return null;
        }

        if (is_array($value)) {
            return array_map(fn ($item) => $this->emptyToNull($item), $value);
        }

        return $value;
    }
}
