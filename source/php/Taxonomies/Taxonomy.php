<?php

namespace EducationEventsManager\Taxonomies;

use EducationEventsManager\HooksRegistrar\Hookable;
use WP_Term;
use WpService\Contracts\__;
use WpService\Contracts\AddAction;
use WpService\Contracts\AddFilter;
use WpService\Contracts\GetOption;
use WpService\Contracts\RegisterTaxonomy;
use WpService\Contracts\TermExists;
use WpService\Contracts\UpdateOption;
use WpService\Contracts\WpInsertTerm;
use WpService\Contracts\WpUpdateTerm;

abstract class Taxonomy implements Hookable
{
    abstract public function getName(): string;
    abstract public function getObjectType(): string;
    abstract public function getArgs(): array;
    abstract public function getLabelSingular(): string;
    abstract public function getLabelPlural(): string;

    public function __construct(
        protected AddAction&AddFilter&RegisterTaxonomy&__&GetOption&UpdateOption&TermExists&WpInsertTerm&WpUpdateTerm $wpService
    ) {
    }

    public function addHooks(): void
    {
        $this->wpService->addAction('init', [$this, 'register']);
        $this->wpService->addAction('init', [$this, 'seed']);

        if ($this->sortsBySeed()) {
            $this->wpService->addFilter('get_terms', [$this, 'sortTermsBySeed'], 10, 3);
        }
    }

    public function register(): void
    {
        $args = array_merge($this->getArgs(), [
            'labels' => $this->getLabels(),
        ]);

        $this->wpService->registerTaxonomy($this->getName(), $this->getObjectType(), $args);
    }

    private function getLabels()
    {
        $labelSingular = $this->getLabelSingular();
        $labelPlural   = $this->getLabelPlural();

        return[
            'name'                       => $labelPlural,
            'singular_name'              => $labelSingular,
            'search_items'               => sprintf($this->wpService->__('Search %s', 'api-education-events-manager'), $labelPlural),
            'popular_items'              => sprintf($this->wpService->__('Popular %s', 'api-education-events-manager'), $labelPlural),
            'all_items'                  => sprintf($this->wpService->__('All %s', 'api-education-events-manager'), $labelPlural),
            'parent_item'                => sprintf($this->wpService->__('Parent %s', 'api-education-events-manager'), $labelSingular),
            'parent_item_colon'          => sprintf($this->wpService->__('Parent %s:', 'api-education-events-manager'), $labelSingular),
            'edit_item'                  => sprintf($this->wpService->__('Edit %s', 'api-education-events-manager'), $labelSingular),
            'update_item'                => sprintf($this->wpService->__('Update %s', 'api-education-events-manager'), $labelSingular),
            'add_new_item'               => sprintf($this->wpService->__('Add new %s', 'api-education-events-manager'), $labelSingular),
            'new_item_name'              => sprintf($this->wpService->__('New %s name', 'api-education-events-manager'), $labelSingular),
            'separate_items_with_commas' => sprintf($this->wpService->__('Separate %s with commas', 'api-education-events-manager'), $labelPlural),
            'add_or_remove_items'        => sprintf($this->wpService->__('Add or remove %s', 'api-education-events-manager'), $labelPlural),
            'choose_from_most_used'      => sprintf($this->wpService->__('Choose from most used %s', 'api-education-events-manager'), $labelPlural),
            'not_found'                  => sprintf($this->wpService->__('No %s found', 'api-education-events-manager'), $labelPlural),
            'menu_name'                  => $labelPlural,
        ];
    }

    /**
     * Creates missing seed terms and gives existing ones the seed name. A hash
     * of the seed (slugs and names) is stored in an option, so the terms are
     * only checked again when the seed changes. Terms that are no longer in the
     * seed are left as they are, since posts may still use them.
     */
    public function seed(): void
    {
        $seed = $this->getSeed();

        if (empty($seed)) {
            return;
        }

        $optionName = 'education_events_manager_seeded_' . $this->getName();
        $seedHash   = md5((string) json_encode($seed));

        if ($this->wpService->getOption($optionName) === $seedHash) {
            return;
        }

        $allTermsSeeded = true;

        foreach ($seed as $slug => $name) {
            $existing = $this->wpService->termExists($slug, $this->getName());

            $result = is_array($existing)
                ? $this->wpService->wpUpdateTerm((int) $existing['term_id'], $this->getName(), ['name' => $name])
                : $this->wpService->wpInsertTerm($name, $this->getName(), ['slug' => $slug]);

            if ($result instanceof \WP_Error) {
                $allTermsSeeded = false;
            }
        }

        if ($allTermsSeeded) {
            $this->wpService->updateOption($optionName, $seedHash, false);
        }
    }

    /**
     * Whether terms are listed in seed order instead of by name.
     */
    public function sortsBySeed(): bool
    {
        return false;
    }

    /**
     * Orders this taxonomy's terms as in the seed when they are queried by name,
     * which is the default for both get_terms() and the REST API. Terms that are
     * not in the seed keep their order after the seeded ones.
     *
     * @param mixed $terms A list of terms, or a count when fields is 'count'.
     * @param array|null $taxonomies
     * @param array $args
     * @return mixed
     */
    public function sortTermsBySeed(mixed $terms, ?array $taxonomies, array $args): mixed
    {
        if (!is_array($terms) || $taxonomies !== [$this->getName()] || ($args['orderby'] ?? 'name') !== 'name') {
            return $terms;
        }

        foreach ($terms as $term) {
            if (!$term instanceof WP_Term) {
                return $terms;
            }
        }

        $position = array_flip(array_keys($this->getSeed()));
        $order    = ($args['order'] ?? 'ASC') === 'DESC' ? -1 : 1;

        $rank = fn (WP_Term $term): int => $position[$term->slug] ?? PHP_INT_MAX;
        usort($terms, fn (WP_Term $a, WP_Term $b): int => $rank($a) <=> $rank($b));

        return $order === 1 ? $terms : array_reverse($terms);
    }

    /**
     * Seed data for the taxonomy, as slug => name.
     *
     * @return array<string, string>
     */
    public function getSeed(): array
    {
        return [];
    }
}
