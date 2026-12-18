<?php

namespace EducationEventsManager\HooksRegistrar;

use EducationEventsManager\HooksRegistrar\Hookable;

class HooksRegistrar implements HooksRegistrarInterface
{
    public function register(Hookable $object): HooksRegistrarInterface
    {
        $object->addHooks();

        return $this;
    }
}
