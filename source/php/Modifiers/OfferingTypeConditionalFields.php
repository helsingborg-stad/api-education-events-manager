<?php

namespace EducationEventsManager\Modifiers;

use EducationEventsManager\HooksRegistrar\Hookable;
use WpService\Contracts\AddFilter;
use WpService\Contracts\GetTermBy;

/**
 * Shows the time fields that belong to the chosen offering type.
 *
 * Occasions and registration deadlines belong to offerings with upcoming
 * dates, availability and bookable periods to offerings booked on demand,
 * where "bookable until" takes the place of a registration deadline. The condition needs the
 * term id, which differs between sites, so it is looked up by slug when the
 * field loads. Without a chosen type every field is shown.
 */
class OfferingTypeConditionalFields implements Hookable
{
    private const OFFERING_TYPE_FIELD = 'field_iem_offeringType';

    private const FIELDS_HIDDEN_FOR = [
        'on-demand' => [
            'field_iem_fixedDatesHeading',
            'field_iem_occasions',
            'field_iem_registrationDeadline',
        ],
        'scheduled' => [
            'field_iem_noFixedDatesHeading',
            'field_iem_availabilityText',
            'field_iem_availableFrom',
            'field_iem_availableUntil',
            'field_iem_bookableFrom',
            'field_iem_bookableUntil',
        ],
    ];

    public function __construct(private AddFilter&GetTermBy $wpService)
    {
    }

    public function addHooks(): void
    {
        foreach (self::FIELDS_HIDDEN_FOR as $fieldKeys) {
            foreach ($fieldKeys as $fieldKey) {
                $this->wpService->addFilter('acf/load_field/key=' . $fieldKey, array($this, 'addCondition'));
            }
        }
    }

    public function addCondition(mixed $field): mixed
    {
        if (!is_array($field) || !isset($field['key'])) {
            return $field;
        }

        foreach (self::FIELDS_HIDDEN_FOR as $slug => $fieldKeys) {
            if (in_array($field['key'], $fieldKeys, true)) {
                return $this->hideForTerm($field, $slug);
            }
        }

        return $field;
    }

    private function hideForTerm(array $field, string $slug): array
    {
        $term = $this->wpService->getTermBy('slug', $slug, 'offering-type');

        if (!$term instanceof \WP_Term) {
            return $field;
        }

        $rule   = array(
            'field'    => self::OFFERING_TYPE_FIELD,
            'operator' => '!==',
            'value'    => (string) $term->term_id,
        );
        $groups = is_array($field['conditional_logic'] ?? null) ? $field['conditional_logic'] : array(array());

        $field['conditional_logic'] = array_map(
            static fn (array $group) => array_merge($group, array($rule)),
            $groups
        );

        return $field;
    }
}
