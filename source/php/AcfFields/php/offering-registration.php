<?php 

if (function_exists('acf_add_local_field_group')) {
    acf_add_local_field_group(array(
        'key' => 'group_iem_registration',
        'title' => __('Registration', 'api-education-events-manager'),
        'fields' => array(
            0 => array(
                'key' => 'field_iem_registrationMethod',
                'label' => __('Registration method', 'api-education-events-manager'),
                'name' => 'registrationMethod',
                'aria-label' => '',
                'type' => 'button_group',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'choices' => array(
                    'link' => __('Link', 'api-education-events-manager'),
                    'email' => __('Email', 'api-education-events-manager'),
                    'none' => __('No registration', 'api-education-events-manager'),
                ),
                'default_value' => 'link',
                'return_format' => 'value',
                'allow_null' => 0,
                'layout' => 'horizontal',
            ),
            1 => array(
                'key' => 'field_iem_registrationUrl',
                'label' => __('Registration link', 'api-education-events-manager'),
                'name' => 'registrationUrl',
                'aria-label' => '',
                'type' => 'url',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => array(
                    0 => array(
                        0 => array(
                            'field' => 'field_iem_registrationMethod',
                            'operator' => '==',
                            'value' => 'link',
                        ),
                    ),
                ),
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => __('https://', 'api-education-events-manager'),
            ),
            2 => array(
                'key' => 'field_iem_registrationEmail',
                'label' => __('Registration email', 'api-education-events-manager'),
                'name' => 'registrationEmail',
                'aria-label' => '',
                'type' => 'email',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => array(
                    0 => array(
                        0 => array(
                            'field' => 'field_iem_registrationMethod',
                            'operator' => '==',
                            'value' => 'email',
                        ),
                    ),
                ),
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
            ),
            3 => array(
                'key' => 'field_iem_registrationInfo',
                'label' => __('Registration info', 'api-education-events-manager'),
                'name' => 'registrationInfo',
                'aria-label' => '',
                'type' => 'textarea',
                'instructions' => __('E.g. "The principal orders via email".', 'api-education-events-manager'),
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'maxlength' => '',
                'rows' => 3,
                'placeholder' => '',
                'new_lines' => '',
            ),
        ),
        'location' => array(
        ),
        'location' => array(
            0 => array(
                0 => array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'offering',
                ),
            ),
        ),
        'menu_order' => 4,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'left',
        'instruction_placement' => 'label',
        'hide_on_screen' => array(
            0 => 'discussion',
            1 => 'comments',
            2 => 'format',
            3 => 'send-trackbacks',
        ),
        'active' => true,
        'description' => '',
        'show_in_rest' => 1,
    ));
}
