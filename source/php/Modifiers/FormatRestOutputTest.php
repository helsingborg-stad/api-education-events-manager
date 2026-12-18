<?php

namespace EducationEventsManager\Modifiers;

use PHPUnit\Framework\TestCase;
use WP_REST_Response;
use WP_Term;
use WpService\Contracts\AddFilter;
use WpService\Contracts\GetPostMeta;
use WpService\Contracts\GetTerm;
use WpService\Contracts\GetTermMeta;
use WpService\Contracts\WpGetAttachmentUrl;

class FormatRestOutputTest extends TestCase
{
    private const FIELDS = [
        'schoolForm'                    => ['key' => 'field_iem_schoolForm', 'type' => 'taxonomy', 'taxonomy' => 'school-form'],
        'organization'                  => ['key' => 'field_iem_organization', 'type' => 'taxonomy', 'taxonomy' => 'organization'],
        'offeringType'                  => ['key' => 'field_iem_offeringType', 'type' => 'taxonomy', 'taxonomy' => 'offering-type', 'field_type' => 'radio'],
        'onlineAttendenceUrl'           => ['key' => 'field_iem_onlineAttendenceUrl', 'type' => 'url'],
        'locationAddress'               => ['key' => 'field_iem_locationAddress', 'type' => 'google_map'],
        'exclude_from_google_translate' => ['key' => 'field_other_plugin', 'type' => 'true_false'],
        'images'                        => ['key' => 'field_iem_images', 'type' => 'gallery'],
        'pricesList'                    => [
            'key'        => 'field_iem_pricesList',
            'type'       => 'repeater',
            'sub_fields' => [
                ['name' => 'price', 'type' => 'number'],
                ['name' => 'unit', 'type' => 'select', 'choices' => ['per_occasion' => 'per tillfälle']],
                ['name' => 'priceLabel', 'type' => 'text'],
            ],
        ],
        'registrationDeadline'          => ['key' => 'field_iem_registrationDeadline', 'type' => 'date_picker'],
    ];

    /**
     * @testdox gives fields names that say what they hold
     */
    public function testRenamesFields(): void
    {
        $acf = static::format(['schoolForm' => [46], 'onlineAttendenceUrl' => 'https://example.org']);

        static::assertSame(['targetGroups', 'onlineUrl'], array_keys($acf));
    }

    /**
     * @testdox gives terms with id, slug and name, in the chosen order, and a single term for a radio field
     */
    public function testFormatsTerms(): void
    {
        $acf = static::format(['schoolForm' => [46, 47], 'offeringType' => 3]);

        static::assertSame(
            [['id' => 46, 'slug' => 'term-46', 'name' => 'Term 46'], ['id' => 47, 'slug' => 'term-47', 'name' => 'Term 47']],
            $acf['targetGroups']
        );
        static::assertSame(['id' => 3, 'slug' => 'term-3', 'name' => 'Term 3'], $acf['offeringType']);
    }

    /**
     * @testdox leaves out fields from other plugins
     */
    public function testLeavesOutOtherFields(): void
    {
        static::assertArrayNotHasKey('exclude_from_google_translate', static::format(['exclude_from_google_translate' => false]));
    }

    /**
     * @testdox adds select labels and renames sub fields in rows
     */
    public function testFormatsRows(): void
    {
        $acf = static::format([
            'pricesList'           => [['price' => 120, 'unit' => 'per_occasion', 'priceLabel' => '']],
            'registrationDeadline' => '20261231',
        ]);

        static::assertSame([['price' => 120, 'unit' => 'per_occasion', 'unitLabel' => 'per tillfälle', 'priceLabel' => null]], $acf['prices']);
        static::assertSame('20261231', $acf['registrationDeadline']);
    }

    /**
     * @testdox keeps only address and coordinates of a location, and empty values become null
     */
    public function testFormatsAddressAndEmptyValues(): void
    {
        $acf = static::format([
            'locationAddress'     => ['address' => 'Kungsgatan 11', 'lat' => 56.04, 'lng' => 12.69, 'place_id' => 'x', 'zoom' => 13],
            'onlineAttendenceUrl' => '',
            'schoolForm'          => [],
        ]);

        static::assertSame(['address' => 'Kungsgatan 11', 'lat' => 56.04, 'lng' => 12.69], $acf['locationAddress']);
        static::assertNull($acf['onlineUrl']);
        static::assertNull($acf['targetGroups']);
    }

    /**
     * @testdox gives images with url and alt text
     */
    public function testFormatsImages(): void
    {
        static::assertSame(
            [['id' => 55, 'url' => 'https://example.org/bild.jpg', 'alt' => 'Elever i klassrum']],
            static::format(['images' => [55, 99]])['images']
        );
    }

    /**
     * @testdox gives organizers their contact details, as in api-event-manager
     */
    public function testFormatsOrganizerContactDetails(): void
    {
        static::assertSame(
            [[
                'id'        => 32,
                'slug'      => 'term-32',
                'name'      => 'Term 32',
                'address'   => null,
                'url'       => 'https://example.org',
                'email'     => 'pc@example.org',
                'telephone' => '042-10 50 00',
                'contact'   => null,
            ]],
            static::format(['organization' => [32]])['organizers']
        );
    }

    private static function format(array $acf): array
    {
        $response       = new WP_REST_Response();
        $response->data = ['acf' => $acf];
        $modifier       = new FormatRestOutput(
            static::createWpService(),
            'offering',
            static fn (string $key) => self::FIELDS[$key] ?? false
        );

        return $modifier->format($response)->data['acf'];
    }

    private static function createWpService(): AddFilter&GetTerm&GetTermMeta&WpGetAttachmentUrl&GetPostMeta
    {
        return new class implements AddFilter, GetTerm, GetTermMeta, WpGetAttachmentUrl, GetPostMeta {
            public function getTermMeta(int $termId, string $key = '', bool $single = false): mixed
            {
                return ['url' => 'https://example.org', 'email' => 'pc@example.org', 'telephone' => '042-10 50 00', 'contact' => ''][$key] ?? '';
            }

            public function wpGetAttachmentUrl(int $attachmentId = 0): string|false
            {
                return $attachmentId === 55 ? 'https://example.org/bild.jpg' : false;
            }

            public function getPostMeta(int $postId, string $key = '', bool $single = false): mixed
            {
                return 'Elever i klassrum';
            }

            public function addFilter(string $hookName, callable $callback, int $priority = 10, int $acceptedArgs = 1): true
            {
                return true;
            }

            public function getTerm(int|object $term, string $taxonomy = '', string $output = 'OBJECT', string $filter = 'raw'): WP_Term|array|\WP_Error|null
            {
                $wpTerm          = new WP_Term(new \stdClass());
                $wpTerm->term_id = (int) $term;
                $wpTerm->slug    = 'term-' . $term;
                $wpTerm->name    = 'Term ' . $term;

                return $wpTerm;
            }
        };
    }
}
