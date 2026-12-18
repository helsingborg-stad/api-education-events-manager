<?php

namespace EducationEventsManager\Taxonomies;

class Participants extends Taxonomy
{
    public function getName(): string
    {
        return 'participants';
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
        return $this->wpService->__('Participants', 'api-education-events-manager');
    }

    public function getLabelPlural(): string
    {
        return $this->wpService->__('Participants', 'api-education-events-manager');
    }

    public function getSeed(): array
    {
        return [
            'with-students'    => $this->wpService->__('With students', 'api-education-events-manager'),
            'without-students' => $this->wpService->__('Without students', 'api-education-events-manager'),
        ];
    }
}
