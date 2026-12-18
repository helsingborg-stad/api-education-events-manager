<?php

namespace EducationEventsManager\Taxonomies;

class StaffRole extends Taxonomy
{
    public function getName(): string
    {
        return 'staff-role';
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
        return $this->wpService->__('Staff role', 'api-education-events-manager');
    }

    public function getLabelPlural(): string
    {
        return $this->wpService->__('Staff roles', 'api-education-events-manager');
    }

    public function getSeed(): array
    {
        return [
            'teachers'        => $this->wpService->__('Teachers', 'api-education-events-manager'),
            'preschool-staff' => $this->wpService->__('Preschool staff', 'api-education-events-manager'),
            'school-leaders'  => $this->wpService->__('School leaders', 'api-education-events-manager'),
            'student-health'  => $this->wpService->__('Student health', 'api-education-events-manager'),
            'administration'  => $this->wpService->__('Administration', 'api-education-events-manager'),
            'all-staff'       => $this->wpService->__('All staff', 'api-education-events-manager'),
        ];
    }
}
