<?php

namespace EducationEventsManager\Modifiers;

use PHPUnit\Framework\TestCase;
use WP_REST_Response;
use WpService\Contracts\AddFilter;

class HideConditionalFieldsInRestTest extends TestCase
{
    private const FIELDS = [
        'offeringType'           => ['key' => 'field_iem_offeringType', 'name' => 'offeringType'],
        'field_iem_offeringType' => ['key' => 'field_iem_offeringType', 'name' => 'offeringType'],
        'occasions'              => [
            'name'              => 'occasions',
            'conditional_logic' => [[['field' => 'field_iem_offeringType', 'operator' => '!==', 'value' => '3']]],
        ],
        'isFree'                 => ['key' => 'field_iem_isFree', 'name' => 'isFree'],
        'field_iem_isFree'       => ['key' => 'field_iem_isFree', 'name' => 'isFree'],
        'pricesList'             => [
            'name'              => 'pricesList',
            'conditional_logic' => [[['field' => 'field_iem_isFree', 'operator' => '!=', 'value' => '1']]],
        ],
        'schoolForm'             => ['key' => 'field_iem_schoolForm', 'name' => 'schoolForm'],
        'field_iem_schoolForm'   => ['key' => 'field_iem_schoolForm', 'name' => 'schoolForm'],
        'note'                   => [
            'name'              => 'note',
            'conditional_logic' => [
                [['field' => 'field_iem_schoolForm', 'operator' => '==', 'value' => '45']],
                [['field' => 'field_iem_isFree', 'operator' => '==', 'value' => '1']],
            ],
        ],
    ];

    /**
     * @testdox sets fields hidden by their conditions to null
     */
    public function testHidesFields(): void
    {
        $response = static::filter([
            'offeringType' => 3,
            'occasions'    => [['date' => '20261231']],
            'isFree'       => true,
            'pricesList'   => [['price' => 120]],
        ]);

        static::assertNull($response->data['acf']['occasions']);
        static::assertNull($response->data['acf']['pricesList']);
        static::assertSame(3, $response->data['acf']['offeringType']);
    }

    /**
     * @testdox keeps fields whose conditions match
     */
    public function testKeepsShownFields(): void
    {
        $response = static::filter([
            'offeringType' => 2,
            'occasions'    => [['date' => '20261231']],
            'isFree'       => false,
            'pricesList'   => [['price' => 120]],
        ]);

        static::assertSame([['date' => '20261231']], $response->data['acf']['occasions']);
        static::assertSame([['price' => 120]], $response->data['acf']['pricesList']);
    }

    /**
     * @testdox shows a field when any condition group matches, also on one of several terms
     */
    public function testAnyGroupAndAnyTerm(): void
    {
        $response = static::filter(['schoolForm' => [46, 45], 'isFree' => false, 'note' => 'Text']);

        static::assertSame('Text', $response->data['acf']['note']);
    }

    /**
     * @testdox registers on the REST output of the post type
     */
    public function testRegistersFilter(): void
    {
        $wpService = static::createWpService();

        (new HideConditionalFieldsInRest($wpService, 'offering'))->addHooks();

        static::assertArrayHasKey('rest_prepare_offering', $wpService->addedFilters);
    }

    private static function filter(array $acf): WP_REST_Response
    {
        $response       = new WP_REST_Response();
        $response->data = ['acf' => $acf];
        $modifier       = new HideConditionalFieldsInRest(
            static::createWpService(),
            'offering',
            static fn (string $key) => self::FIELDS[$key] ?? false
        );

        return $modifier->hideFields($response);
    }

    private static function createWpService(): AddFilter
    {
        return new class implements AddFilter {
            public array $addedFilters = [];

            public function addFilter(string $hookName, callable $callback, int $priority = 10, int $acceptedArgs = 1): true
            {
                $this->addedFilters[$hookName][] = $callback;
                return true;
            }
        };
    }
}
