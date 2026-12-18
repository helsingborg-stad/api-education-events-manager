<?php

namespace EducationEventsManager\Helper;

use PHPUnit\Framework\TestCase;
use WpService\Contracts\AddAction;
use WpService\Contracts\LoadPluginTextdomain;

class LoadTextDomainTest extends TestCase
{
    /**
     * @testdox loads translations from the plugin languages folder, relative to the plugins directory
     */
    public function testLoadsTextDomainWithPathRelativeToPluginsDirectory(): void
    {
        if (!defined('INTERNAL_EVENTS_MANAGER_PATH')) {
            define('INTERNAL_EVENTS_MANAGER_PATH', '/var/www/html/wp-content/plugins/api-education-events-manager/');
        }

        $wpService = static::createWpService();
        (new LoadTextDomain('api-education-events-manager', $wpService))->loadTextDomain();

        static::assertSame(
            ['api-education-events-manager', false, 'api-education-events-manager/languages'],
            $wpService->loaded
        );
    }

    private static function createWpService(): AddAction|LoadPluginTextdomain
    {
        return new class implements AddAction, LoadPluginTextdomain {
            public array $loaded = [];

            public function addAction(string $hookName, callable $callback, int $priority = 10, int $acceptedArgs = 1): true
            {
                return true;
            }

            public function loadPluginTextdomain(string $domain, string|false $deprecated = false, string|false $pluginRelPath = false): bool
            {
                $this->loaded = [$domain, $deprecated, $pluginRelPath];
                return true;
            }
        };
    }
}
