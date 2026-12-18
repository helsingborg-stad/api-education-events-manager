<?php

namespace EducationEventsManager;

class AppConfig implements AppConfigInterface
{
    public function getTextDomain(): string
    {
        return 'api-education-events-manager';
    }

    public function getOfferingPostType(): string
    {
        return 'offering';
    }
}
