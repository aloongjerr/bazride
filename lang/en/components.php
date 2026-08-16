<?php

return [
    'actions' => [
        'manage' => 'Manage',
        'save_activate' => 'Save and Activate',
        'search' => 'Search',
        'location_not_exist' => [
            'label' => 'Can\'t find your area?',
            'heading' => 'Area not registered',
            'description' => 'If the area you want to select is not on the list, it is possible that there are no Provider offering services in that area, or the area has not yet been registered in :app_name.',
            'instruction' => 'Submit a request for us to notify nearby Providers to consider this area.',
        ],
    ],
    'postcode_field_set' => [
        'label' => 'Area',
        'postcode' => [
            'label' => 'Postcode',
        ],
        'city' => [
            'label' => 'City',
        ],
        'state' => [
            'label' => 'State',
        ]
    ],
];
