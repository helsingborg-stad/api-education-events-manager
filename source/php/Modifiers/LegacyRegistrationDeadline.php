<?php

namespace EducationEventsManager\Modifiers;

use EducationEventsManager\HooksRegistrar\Hookable;
use WpService\Contracts\AddFilter;
use WpService\Contracts\GetPostMeta;

/**
 * Reads the registration deadline from the earlier repeater when it is not set.
 *
 * Registration deadlines used to be a repeater (registrationDeadlines), and
 * are now a single date. An offering saved before the change keeps its first
 * date this way, in the form and in the REST output, until it is saved again.
 */
class LegacyRegistrationDeadline implements Hookable
{
    private const FIELD_KEY = 'field_iem_registrationDeadline';

    private const LEGACY_META_KEY = 'registrationDeadlines_0_date';

    public function __construct(private AddFilter&GetPostMeta $wpService)
    {
    }

    public function addHooks(): void
    {
        $this->wpService->addFilter('acf/load_value/key=' . self::FIELD_KEY, array($this, 'loadValue'), 10, 2);
    }

    public function loadValue(mixed $value, mixed $postId): mixed
    {
        if (!empty($value) || !is_numeric($postId)) {
            return $value;
        }

        $legacy = $this->wpService->getPostMeta((int) $postId, self::LEGACY_META_KEY, true);

        return is_string($legacy) && $legacy !== '' ? $legacy : $value;
    }
}
