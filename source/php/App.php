<?php

namespace InternalEventsManager;

use InternalEventsManager\HooksRegistrar\HooksRegistrarInterface;
use WpService\WpService;

class App
{
    public function __construct(
        private AppConfigInterface $appConfig,
        private WpService $wpService,
        private HooksRegistrarInterface $hooksRegistrar
    ) {
    }

    public function loadPluginTextDomain(): void
    {
        $loadTextDomain = new \InternalEventsManager\Helper\LoadTextDomain($this->appConfig->getTextDomain(), $this->wpService);
        $this->hooksRegistrar->register($loadTextDomain);
    }

    public function setupAcfExportManager(): void
    {
        $acfExportManager = new \InternalEventsManager\Helper\RegisterAcfExportManager($this->wpService);
        $this->hooksRegistrar->register($acfExportManager);
    }

    public function disableGutenbergEditor(): void
    {
        $disableGutenbergEditor = new \InternalEventsManager\Modifiers\DisableGutenbergEditor($this->wpService);
        $this->hooksRegistrar->register($disableGutenbergEditor);
    }

    public function setupOfferingTypeConditionalFields(): void
    {
        $offeringTypeConditionalFields = new \InternalEventsManager\Modifiers\OfferingTypeConditionalFields($this->wpService);
        $this->hooksRegistrar->register($offeringTypeConditionalFields);
    }

    public function setupLegacyRegistrationDeadline(): void
    {
        $legacyRegistrationDeadline = new \InternalEventsManager\Modifiers\LegacyRegistrationDeadline($this->wpService);
        $this->hooksRegistrar->register($legacyRegistrationDeadline);
    }

    public function hideConditionalFieldsInRest(): void
    {
        $hideConditionalFieldsInRest = new \InternalEventsManager\Modifiers\HideConditionalFieldsInRest($this->wpService, $this->appConfig->getOfferingPostType());
        $this->hooksRegistrar->register($hideConditionalFieldsInRest);
    }

    public function formatRestOutput(): void
    {
        $formatRestOutput = new \InternalEventsManager\Modifiers\FormatRestOutput($this->wpService, $this->appConfig->getOfferingPostType());
        $this->hooksRegistrar->register($formatRestOutput);
    }

    public function setupPostTypes(): void
    {
        $offeringPostType = new \InternalEventsManager\PostTypes\Offering($this->wpService, $this->appConfig->getOfferingPostType());
        $this->hooksRegistrar->register($offeringPostType);
    }

    /**
     * Everything that should be filterable through the REST API is a taxonomy,
     * e.g. /wp/v2/offerings?school-form=12&subject=4
     */
    public function setupTaxonomies(): void
    {
        $this->hooksRegistrar->register(new \InternalEventsManager\Taxonomies\OfferingType($this->wpService));
        $this->hooksRegistrar->register(new \InternalEventsManager\Taxonomies\SchoolForm($this->wpService));
        $this->hooksRegistrar->register(new \InternalEventsManager\Taxonomies\Participants($this->wpService));
        $this->hooksRegistrar->register(new \InternalEventsManager\Taxonomies\StaffRole($this->wpService));
        $this->hooksRegistrar->register(new \InternalEventsManager\Taxonomies\Subject($this->wpService));
        $this->hooksRegistrar->register(new \InternalEventsManager\Taxonomies\Label($this->wpService));
        $this->hooksRegistrar->register(new \InternalEventsManager\Taxonomies\Organization($this->wpService));
    }
}
