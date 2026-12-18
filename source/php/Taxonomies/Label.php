<?php

namespace EducationEventsManager\Taxonomies;

class Label extends Taxonomy
{
    public function getName(): string
    {
        return 'label';
    }

    public function getObjectType(): string
    {
        return 'offering';
    }

    public function getArgs(): array
    {
        return array(
            'show_in_rest'      => true,
            'public'            => true,
            'hierarchical'      => false,
            'show_ui'           => true,
            'show_admin_column' => true,
            'meta_box_cb'       => false,
        );
    }

    public function getLabelSingular(): string
    {
        return $this->wpService->__('Label', 'api-education-events-manager');
    }

    public function getLabelPlural(): string
    {
        return $this->wpService->__('Labels', 'api-education-events-manager');
    }

    public function getSeed(): array
    {
        return [
            'digital'       => $this->wpService->__('Digital', 'api-education-events-manager'),
            'limited-seats' => $this->wpService->__('Limited number of seats', 'api-education-events-manager'),
        ];
    }
}
