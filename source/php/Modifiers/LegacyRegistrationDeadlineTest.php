<?php

namespace EducationEventsManager\Modifiers;

use PHPUnit\Framework\TestCase;
use WpService\Contracts\AddFilter;
use WpService\Contracts\GetPostMeta;

class LegacyRegistrationDeadlineTest extends TestCase
{
    /**
     * @testdox reads the first date of the earlier repeater when the deadline is empty
     */
    public function testReadsLegacyDate(): void
    {
        $modifier = new LegacyRegistrationDeadline(static::createWpService(['registrationDeadlines_0_date' => '20261227']));

        static::assertSame('20261227', $modifier->loadValue(null, 77));
    }

    /**
     * @testdox keeps a saved deadline
     */
    public function testKeepsSavedDeadline(): void
    {
        $modifier = new LegacyRegistrationDeadline(static::createWpService(['registrationDeadlines_0_date' => '20261227']));

        static::assertSame('20270110', $modifier->loadValue('20270110', 77));
    }

    /**
     * @testdox leaves the value empty without an earlier date or a post
     */
    public function testLeavesEmptyValue(): void
    {
        $modifier = new LegacyRegistrationDeadline(static::createWpService([]));

        static::assertNull($modifier->loadValue(null, 77));
        static::assertSame('', $modifier->loadValue('', 'options'));
    }

    /**
     * @testdox registers a load value filter for the deadline field
     */
    public function testRegistersFilter(): void
    {
        $wpService = static::createWpService([]);

        (new LegacyRegistrationDeadline($wpService))->addHooks();

        static::assertArrayHasKey('acf/load_value/key=field_iem_registrationDeadline', $wpService->addedFilters);
    }

    private static function createWpService(array $meta): AddFilter&GetPostMeta
    {
        return new class ($meta) implements AddFilter, GetPostMeta {
            public array $addedFilters = [];

            public function __construct(private array $meta)
            {
            }

            public function addFilter(string $hookName, callable $callback, int $priority = 10, int $acceptedArgs = 1): true
            {
                $this->addedFilters[$hookName][] = $callback;
                return true;
            }

            public function getPostMeta(int $postId, string $key = '', bool $single = false): mixed
            {
                return $this->meta[$key] ?? '';
            }
        };
    }
}
