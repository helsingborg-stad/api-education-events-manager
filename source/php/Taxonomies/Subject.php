<?php

namespace EducationEventsManager\Taxonomies;

class Subject extends Taxonomy
{
    public function getName(): string
    {
        return 'subject';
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
        return $this->wpService->__('Subject or area', 'api-education-events-manager');
    }

    public function getLabelPlural(): string
    {
        return $this->wpService->__('Subjects and areas', 'api-education-events-manager');
    }

    /**
     * The compulsory school subjects according to Skolverket, the subject
     * groups NO and SO, and the cross-curricular areas.
     */
    public function getSeed(): array
    {
        return [
            'art'                             => $this->wpService->__('Art', 'api-education-events-manager'),
            'biology'                         => $this->wpService->__('Biology', 'api-education-events-manager'),
            'chemistry'                       => $this->wpService->__('Chemistry', 'api-education-events-manager'),
            'civics'                          => $this->wpService->__('Civics', 'api-education-events-manager'),
            'crafts'                          => $this->wpService->__('Crafts', 'api-education-events-manager'),
            'english'                         => $this->wpService->__('English', 'api-education-events-manager'),
            'geography'                       => $this->wpService->__('Geography', 'api-education-events-manager'),
            'history'                         => $this->wpService->__('History', 'api-education-events-manager'),
            'home-economics'                  => $this->wpService->__('Home and consumer studies', 'api-education-events-manager'),
            'mathematics'                     => $this->wpService->__('Mathematics', 'api-education-events-manager'),
            'modern-languages'                => $this->wpService->__('Modern languages', 'api-education-events-manager'),
            'mother-tongue'                   => $this->wpService->__('Mother tongue', 'api-education-events-manager'),
            'music'                           => $this->wpService->__('Music', 'api-education-events-manager'),
            'physical-education'              => $this->wpService->__('Physical education and health', 'api-education-events-manager'),
            'physics'                         => $this->wpService->__('Physics', 'api-education-events-manager'),
            'religion'                        => $this->wpService->__('Religion', 'api-education-events-manager'),
            'science'                         => $this->wpService->__('Science', 'api-education-events-manager'),
            'sign-language'                   => $this->wpService->__('Sign language for the hearing', 'api-education-events-manager'),
            'social-studies'                  => $this->wpService->__('Social studies', 'api-education-events-manager'),
            'swedish'                         => $this->wpService->__('Swedish', 'api-education-events-manager'),
            'swedish-second-language'         => $this->wpService->__('Swedish as a second language', 'api-education-events-manager'),
            'technology'                      => $this->wpService->__('Technology', 'api-education-events-manager'),
            'core-values'                     => $this->wpService->__('Core values', 'api-education-events-manager'),
            'safety-health-study-environment' => $this->wpService->__('Safety, health and study environment', 'api-education-events-manager'),
        ];
    }
}
