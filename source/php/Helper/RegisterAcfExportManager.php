<?php

namespace EducationEventsManager\Helper;

use EducationEventsManager\HooksRegistrar\Hookable;
use WpService\Contracts\AddAction;

class RegisterAcfExportManager implements Hookable
{
    public function __construct(private AddAction $wpService)
    {
    }

    public function addHooks(): void
    {
        $this->wpService->addAction('init', array($this, 'registerAcfExportManager'));
    }

    public function registerAcfExportManager(): void
    {
        $path = defined('INTERNAL_EVENTS_MANAGER_PATH') ? constant('INTERNAL_EVENTS_MANAGER_PATH') . 'source/php/AcfFields/' : '';

        $acfExportManager = new \AcfExportManager\AcfExportManager();
        $acfExportManager->setTextdomain('api-education-events-manager');
        $acfExportManager->setExportFolder($path);
        $acfExportManager->autoExport(array(
            'offering-filters'      => 'group_iem_filters',
            'offering-presentation' => 'group_iem_presentation',
            'offering-place'        => 'group_iem_place',
            'offering-time'         => 'group_iem_time',
            'offering-registration' => 'group_iem_registration',
            'offering-price'        => 'group_iem_price',
            'organization'          => 'group_iem_organization',
        ));

        $acfExportManager->import();
    }
}
