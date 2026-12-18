<?php

namespace EducationEventsManager\PostTypes;

use EducationEventsManager\PostTypes\Icons\Icon;
use WpService\Contracts\AddAction;
use WpService\Contracts\RegisterPostType;
use WpService\Contracts\__;

class Offering extends PostType
{
    public function __construct(AddAction&RegisterPostType&__ $wpService, private string $postType)
    {
        parent::__construct($wpService);
    }

    public function getName(): string
    {
        return $this->postType;
    }

    public function getArgs(): array
    {
        return [
            'show_in_rest' => true,
            'public'       => true,
            'hierarchical' => false,
            'has_archive'  => false,
            'menu_icon'    => (new Icon('Event'))->getIcon(),
            'rest_base'    => 'offerings',
            'supports'     => ['title', 'editor', 'excerpt', 'revisions'],
        ];
    }

    public function getLabelSingular(): string
    {
        return $this->wpService->__('Offering', 'api-education-events-manager');
    }

    public function getLabelPlural(): string
    {
        return $this->wpService->__('Offerings', 'api-education-events-manager');
    }
}
