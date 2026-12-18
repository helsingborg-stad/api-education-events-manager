<?php

namespace EducationEventsManager;

interface AppConfigInterface
{
    public function getTextDomain(): string;
    public function getOfferingPostType(): string;
}
