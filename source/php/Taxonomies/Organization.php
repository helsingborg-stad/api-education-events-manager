<?php

namespace EducationEventsManager\Taxonomies;

class Organization extends Taxonomy
{
    public function getName(): string
    {
        return 'organization';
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
        return $this->wpService->__('Organizer', 'api-education-events-manager');
    }

    public function getLabelPlural(): string
    {
        return $this->wpService->__('Organizers', 'api-education-events-manager');
    }
}
