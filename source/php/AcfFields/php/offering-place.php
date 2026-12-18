<?php 

if (function_exists('acf_add_local_field_group')) {
    acf_add_local_field_group(array(
        'key' => 'group_iem_place',
        'title' => __('Place', 'api-education-events-manager'),
        'fields' => array(
            0 => array(
                'key' => 'field_iem_attendancemode',
                'label' => __('Attendance mode', 'api-education-events-manager'),
                'name' => 'attendancemode',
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
                    'offline' => __('On site', 'api-education-events-manager'),
                    'online' => __('Online', 'api-education-events-manager'),
                    'mixed' => __('On site and online', 'api-education-events-manager'),
                ),
                'default_value' => 'offline',
                'return_format' => 'value',
                'allow_null' => 0,
                'layout' => 'horizontal',
            ),
            1 => array(
                'key' => 'field_iem_locationType',
                'label' => __('Where', 'api-education-events-manager'),
                'name' => 'locationType',
                'aria-label' => '',
                'type' => 'button_group',
                'instructions' => __('"We come to you" means the organizer comes to (or delivers to) the booking school.', 'api-education-events-manager'),
                'required' => 0,
                'conditional_logic' => array(
                    0 => array(
                        0 => array(
                            'field' => 'field_iem_attendancemode',
                            'operator' => '!=',
                            'value' => 'online',
                        ),
                    ),
                ),
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'choices' => array(
                    'venue' => __('At a venue', 'api-education-events-manager'),
                    'school' => __('We come to you', 'api-education-events-manager'),
                ),
                'default_value' => 'venue',
                'return_format' => 'value',
                'allow_null' => 0,
                'layout' => 'horizontal',
            ),
            2 => array(
                'key' => 'field_iem_locationName',
                'label' => __('Location name', 'api-education-events-manager'),
                'name' => 'locationName',
                'aria-label' => '',
                'type' => 'text',
                'instructions' => __('Only filled in if the offering takes place at a venue.', 'api-education-events-manager'),
                'required' => 0,
                'conditional_logic' => array(
                    0 => array(
                        0 => array(
                            'field' => 'field_iem_attendancemode',
                            'operator' => '!=',
                            'value' => 'online',
                        ),
                        1 => array(
                            'field' => 'field_iem_locationType',
                            'operator' => '==',
                            'value' => 'venue',
                        ),
                    ),
                ),
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'maxlength' => '',
                'placeholder' => __('E.g. Pedagogiskt center', 'api-education-events-manager'),
                'prepend' => '',
                'append' => '',
            ),
            3 => array(
                'key' => 'field_iem_locationAddress',
                'label' => __('Address', 'api-education-events-manager'),
                'name' => 'locationAddress',
                'aria-label' => '',
                'type' => 'google_map',
                'instructions' => __('Only filled in if the offering takes place at a venue.', 'api-education-events-manager'),
                'required' => 0,
                'conditional_logic' => array(
                    0 => array(
                        0 => array(
                            'field' => 'field_iem_attendancemode',
                            'operator' => '!=',
                            'value' => 'online',
                        ),
                        1 => array(
                            'field' => 'field_iem_locationType',
                            'operator' => '==',
                            'value' => 'venue',
                        ),
                    ),
                ),
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'center_lat' => '56.0465',
                'center_lng' => '12.6945',
                'zoom' => 13,
                'height' => '',
            ),
            4 => array(
                'key' => 'field_iem_onlineAttendenceUrl',
                'label' => __('Online link', 'api-education-events-manager'),
                'name' => 'onlineAttendenceUrl',
                'aria-label' => '',
                'type' => 'url',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => array(
                    0 => array(
                        0 => array(
                            'field' => 'field_iem_attendancemode',
                            'operator' => '!=',
                            'value' => 'offline',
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
        'menu_order' => 2,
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
