<?php

namespace EducationEventsManager\PostTypes;

use PHPUnit\Framework\TestCase;
use WP_Post_Type;
use WP_Error;
use WpService\Contracts\__;
use WpService\Contracts\AddAction;
use WpService\Contracts\RegisterPostType;

class OfferingTest extends TestCase
{
    /**
     * @testdox It should return the correct post type name
     */
    public function testGetName()
    {
        $offeringPostType = new Offering(static::createWpService(), 'offering');
        static::assertSame('offering', $offeringPostType->getName());
    }

    /**
     * @testdox post type is available in REST API
     */
    public function testGetArgs()
    {
        $offeringPostType = new Offering(static::createWpService(), 'offering');
        $args             = $offeringPostType->getArgs();

        static::assertArrayHasKey('show_in_rest', $args);
        static::assertTrue($args['show_in_rest']);
    }

    /**
     * @testdox post type is exposed as /wp/v2/offerings
     */
    public function testRestBase()
    {
        $offeringPostType = new Offering(static::createWpService(), 'offering');
        static::assertSame('offerings', $offeringPostType->getArgs()['rest_base']);
    }

    /**
     * @testdox It returns the correct singular label
     */
    public function testGetLabelSingular()
    {
        $offeringPostType = new Offering(static::createWpService(), 'offering');
        static::assertSame('Offering', $offeringPostType->getLabelSingular());
    }

    /**
     * @testdox It returns the correct plural label
     */
    public function testGetLabelPlural()
    {
        $offeringPostType = new Offering(static::createWpService(), 'offering');
        static::assertSame('Offerings', $offeringPostType->getLabelPlural());
    }

    private static function createWpService(): AddAction|RegisterPostType|__
    {
        return new class implements AddAction, RegisterPostType, __ {
            public function addAction(string $hookName, callable $callback, int $priority = 10, int $acceptedArgs = 1): true
            {
                return true;
            }
            public function registerPostType(string $postType, array|string $args = []): WP_Post_Type|WP_Error
            {
                return new \WP_Post_Type([]);
            }
            public function __(string $text, string $domain = 'default'): string
            {
                return $text;
            }
        };
    }
}
