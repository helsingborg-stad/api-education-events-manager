<?php

namespace EducationEventsManager\HooksRegistrar;

use EducationEventsManager\HooksRegistrar\Hookable;

interface HooksRegistrarInterface
{
    public function register(Hookable $object): HooksRegistrarInterface;
}
