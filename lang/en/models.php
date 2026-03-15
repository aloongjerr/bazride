<?php

return [
    'destinations' => [
        'label' => 'Destination',
        'label_plural' => 'Destinations',
        'name' => 'School Name',
        'area' => 'Area',
        'postcode' => 'Postcode',
        'city' => 'City',
        'state' => 'State',
        'form' => [
            'name_placeholder' => 'Example: SK Taiping',
        ]
    ],
    'fetch_areas' => [
        'label' => 'Fetch Area',
        'label_plural' => 'Fetch Areas',
        'name' => 'Name',
        'area' => 'Area',
        'postcode' => 'Postcode',
        'city' => 'City',
        'state' => 'State',
        'form' => [
            'name_placeholder' => 'Example: Taman Rimbun Selatan',
        ]
    ],
    'legal_documents' => [
        'label' => 'Legal Document',
        'label_plural' => 'Legal Documents',
        'name' => 'Name',
        'content' => 'Content',
        'started_at' => 'Effective Date',
        'deleted_at' => 'Until',
    ],
    'providers' => [
        'label' => 'Provider',
        'label_plural' => 'Providers',
        'type' => 'Provider Account Type',
        'business_name' => 'Business Name',
        'ssm' => 'SSM No.',
        'address' => 'Address',
        'postcode' => 'Postcode',
        'city' => 'City',
        'state' => 'State',
        'phone' => 'Phone No.',
        'fax' => 'Fax No.',
        'website' => 'Website Url',
    ],
    'routes' => [
        'label' => 'Route',
        'label_plural' => 'Routes',
        'display_name' => '<span>:destination</span> <x-fas-arrow-right-arrow-left height="16px" class="display-name-icon" /> <span>:fetch_area</span>',
        'destination' => 'Destination School',
        'fetch_area' => 'Pickup Area',
        'fee_structure' => 'Monthly Rates',
        'capacity' => 'Total Seats (capacity)',
        'pickup_time' => 'Scheduled pickup',
        'additional_instruction' => 'Additional Instructions / Notes',
        'form' => [
            'additional_instruction' => 'Example: Students should wait at the security guard post.',
            'trip_type' => 'Type of Trip',
            'one_way' => 'One Way',
            'round_trip' => 'Round Trip',
            'rate' => 'Rate',
        ],
        'table' => [
            'capacity_progress_bar' => [
                'empty' => 'Full',
                'low' => 'Only :count seats left',
                'high' => ':count seats still available',
            ]
        ],
    ],
    'users' => [
        'label' => 'User',
        'label_plural' => 'Users',
        'admin_name' => 'Admin Name',
        'name' => 'Name',
        'email' => 'Email',
    ],
    'vehicles' => [
        'label' => 'Vehicle',
        'label_plural' => 'Vehicles',
        'name' => 'Name',
        'plate_number' => 'Plate No.',
        'type' => 'Vehicle Type',
        'seat_capacity' => 'Seat Capacity',
        'user_id' => 'Driver',
        'enums' => [
            'type' => [
                'van' => 'Van',
                'school_van' => 'School Van',
                'bus' => 'Bus',
                'mini_bus' => 'Mini Bus',
            ],
            'status' => [
                'active' => 'Active',
                'unavailable' => 'Unavailable',
                'maintenance' => 'Under Maintenance',
            ]
        ],
        'form' => [
            'name_placeholder' => 'Example: Van A',
            'plate_number_placeholder' => 'Example: WYG 5690',
        ],
        'table' => [
            'seat_capacity' => ':count seats',
        ]
    ],
];
