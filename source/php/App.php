<?php

namespace EducationEventsManager;

use EducationEventsManager\HooksRegistrar\HooksRegistrarInterface;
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
        $loadTextDomain = new \EducationEventsManager\Helper\LoadTextDomain($this->appConfig->getTextDomain(), $this->wpService);
        $this->hooksRegistrar->register($loadTextDomain);
    }

    public function setupAcfExportManager(): void
    {
        $acfExportManager = new \EducationEventsManager\Helper\RegisterAcfExportManager($this->wpService);
        $this->hooksRegistrar->register($acfExportManager);
    }

    public function disableGutenbergEditor(): void
    {
        $disableGutenbergEditor = new \EducationEventsManager\Modifiers\DisableGutenbergEditor($this->wpService);
        $this->hooksRegistrar->register($disableGutenbergEditor);
    }

    public function setupOfferingTypeConditionalFields(): void
    {
        $offeringTypeConditionalFields = new \EducationEventsManager\Modifiers\OfferingTypeConditionalFields($this->wpService);
        $this->hooksRegistrar->register($offeringTypeConditionalFields);
    }

    public function setupLegacyRegistrationDeadline(): void
    {
        $legacyRegistrationDeadline = new \EducationEventsManager\Modifiers\LegacyRegistrationDeadline($this->wpService);
        $this->hooksRegistrar->register($legacyRegistrationDeadline);
    }

    public function hideConditionalFieldsInRest(): void
    {
        $hideConditionalFieldsInRest = new \EducationEventsManager\Modifiers\HideConditionalFieldsInRest($this->wpService, $this->appConfig->getOfferingPostType());
        $this->hooksRegistrar->register($hideConditionalFieldsInRest);
    }

    public function formatRestOutput(): void
    {
        $formatRestOutput = new \EducationEventsManager\Modifiers\FormatRestOutput($this->wpService, $this->appConfig->getOfferingPostType());
        $this->hooksRegistrar->register($formatRestOutput);
    }

    public function setupPostTypes(): void
    {
        $offeringPostType = new \EducationEventsManager\PostTypes\Offering($this->wpService, $this->appConfig->getOfferingPostType());
        $this->hooksRegistrar->register($offeringPostType);
    }

    /**
     * Everything that should be filterable through the REST API is a taxonomy,
     * e.g. /wp/v2/offerings?school-form=12&subject=4
     */
    public function setupTaxonomies(): void
    {
        $this->hooksRegistrar->register(new \EducationEventsManager\Taxonomies\OfferingType($this->wpService));
        $this->hooksRegistrar->register(new \EducationEventsManager\Taxonomies\SchoolForm($this->wpService));
        $this->hooksRegistrar->register(new \EducationEventsManager\Taxonomies\Participants($this->wpService));
        $this->hooksRegistrar->register(new \EducationEventsManager\Taxonomies\StaffRole($this->wpService));
        $this->hooksRegistrar->register(new \EducationEventsManager\Taxonomies\Subject($this->wpService));
        $this->hooksRegistrar->register(new \EducationEventsManager\Taxonomies\Label($this->wpService));
        $this->hooksRegistrar->register(new \EducationEventsManager\Taxonomies\Organization($this->wpService));
    }
}
