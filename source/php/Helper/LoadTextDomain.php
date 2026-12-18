<?php

namespace EducationEventsManager\Helper;

use EducationEventsManager\HooksRegistrar\Hookable;
use WpService\Contracts\AddAction;
use WpService\Contracts\LoadPluginTextdomain;

class LoadTextDomain implements Hookable
{
    public function __construct(private string $textDomain, private AddAction&LoadPluginTextdomain $wpService)
    {
    }

    public function addHooks(): void
    {
        $this->wpService->addAction('init', array($this, 'loadTextDomain'));
    }

    public function loadTextDomain(): void
    {
        // The path must be relative to WP_PLUGIN_DIR, an absolute path is silently ignored.
        $relativeTo = defined('INTERNAL_EVENTS_MANAGER_PATH') ? basename(constant('INTERNAL_EVENTS_MANAGER_PATH')) . '/languages' : '';
        $this->wpService->loadPluginTextdomain($this->textDomain, false, $relativeTo);
    }
}
