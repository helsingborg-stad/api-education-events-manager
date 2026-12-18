<?php

namespace EducationEventsManager\Modifiers;

use PHPUnit\Framework\TestCase;
use WP_Term;
use WpService\Contracts\AddFilter;
use WpService\Contracts\GetTermBy;

class OfferingTypeConditionalFieldsTest extends TestCase
{
    /**
     * @testdox hides occasions when the offering is booked on demand
     */
    public function testHidesOccasionsForOnDemand(): void
    {
        $modifier = new OfferingTypeConditionalFields(static::createWpService(['on-demand' => 3, 'scheduled' => 2]));

        $field = $modifier->addCondition(['key' => 'field_iem_occasions', 'conditional_logic' => 0]);

        static::assertSame(
            [[['field' => 'field_iem_offeringType', 'operator' => '!==', 'value' => '3']]],
            $field['conditional_logic']
        );
    }

    /**
     * @testdox adds the condition to every existing condition group
     */
    public function testKeepsExistingConditions(): void
    {
        $modifier = new OfferingTypeConditionalFields(static::createWpService(['scheduled' => 2]));
        $existing = ['field' => 'field_iem_other', 'operator' => '==', 'value' => '1'];

        $field = $modifier->addCondition(['key' => 'field_iem_bookableFrom', 'conditional_logic' => [[$existing]]]);

        static::assertSame(
            [[$existing, ['field' => 'field_iem_offeringType', 'operator' => '!==', 'value' => '2']]],
            $field['conditional_logic']
        );
    }

    /**
     * @testdox leaves the field as it is when the offering type term is missing
     */
    public function testLeavesFieldWithoutTerm(): void
    {
        $modifier = new OfferingTypeConditionalFields(static::createWpService([]));
        $field    = ['key' => 'field_iem_occasions', 'conditional_logic' => 0];

        static::assertSame($field, $modifier->addCondition($field));
    }

    /**
     * @testdox registers a load filter for each time field
     */
    public function testRegistersFilters(): void
    {
        $wpService = static::createWpService([]);

        (new OfferingTypeConditionalFields($wpService))->addHooks();

        static::assertArrayHasKey('acf/load_field/key=field_iem_occasions', $wpService->addedFilters);
        static::assertArrayHasKey('acf/load_field/key=field_iem_availabilityText', $wpService->addedFilters);
        static::assertCount(9, $wpService->addedFilters);
    }

    private static function createWpService(array $termIds): AddFilter&GetTermBy
    {
        return new class ($termIds) implements AddFilter, GetTermBy {
            public array $addedFilters = [];

            public function __construct(private array $termIds)
            {
            }

            public function addFilter(string $hookName, callable $callback, int $priority = 10, int $acceptedArgs = 1): true
            {
                $this->addedFilters[$hookName][] = $callback;
                return true;
            }

            public function getTermBy(string $field, string|int $value, string $taxonomy = '', string $output = 'OBJECT', string $filter = 'raw'): WP_Term|array|false
            {
                if (!isset($this->termIds[$value])) {
                    return false;
                }

                $term          = new WP_Term(new \stdClass());
                $term->term_id = $this->termIds[$value];

                return $term;
            }
        };
    }
}
