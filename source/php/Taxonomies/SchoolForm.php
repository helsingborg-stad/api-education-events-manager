<?php

namespace EducationEventsManager\Taxonomies;

class SchoolForm extends Taxonomy
{
    public function getName(): string
    {
        return 'school-form';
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
        return $this->wpService->__('Target group', 'api-education-events-manager');
    }

    public function getLabelPlural(): string
    {
        return $this->wpService->__('Target groups', 'api-education-events-manager');
    }

    /**
     * School stages in the order of the school system. Adapted compulsory and
     * upper secondary school are part of their stage, so they have no term of
     * their own.
     */
    public function getSeed(): array
    {
        return [
            'preschool'           => $this->wpService->__('Preschool', 'api-education-events-manager'),
            'after-school-centre' => $this->wpService->__('After-school centre', 'api-education-events-manager'),
            'f-3'                 => $this->wpService->__('Lower stage (F–3)', 'api-education-events-manager'),
            '4-6'                 => $this->wpService->__('Middle stage (4–6)', 'api-education-events-manager'),
            '7-9'                 => $this->wpService->__('Upper stage (7–9)', 'api-education-events-manager'),
            'upper-secondary'     => $this->wpService->__('Upper secondary school', 'api-education-events-manager'),
        ];
    }

    public function sortsBySeed(): bool
    {
        return true;
    }
}
