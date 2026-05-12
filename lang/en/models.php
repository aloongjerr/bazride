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
    'locations' => [
        'label' => 'Location',
        'label_plural' => 'Locations',
        'name' => 'Name',
        'type' => 'Type',
        'postcode' => 'Postcode',
        'city' => 'City',
        'state' => 'State',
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
        'name' => 'Name',
        'vehicle_id' => 'Vehicle',
        'one_way_fee_amount' => 'One way trip Fee',
        'round_trip_fee_amount' => 'Round trip Fee',
//        'display_name' => '<span>:destination</span> <x-fas-arrow-right-arrow-left height="16px" class="display-name-icon" /> <span>:fetch_area</span>',
//        'destination' => 'Destination School',
//        'fetch_area' => 'Pickup Area',
//        'fee_structure' => 'Monthly Rates',
//        'capacity' => 'Total Seats (capacity)',
//        'pickup_time' => 'Scheduled pickup',
//        'additional_instruction' => 'Additional Instructions / Notes',
        'form' => [
            'name' => 'Route Name',
            'is_negotiable' => 'Price is negotiable',
            'negotiation_notes' => 'Negotiation Notes',
//            'additional_instruction' => 'Example: Students should wait at the security guard post.',
//            'trip_type' => 'Type of Trip',
//            'one_way' => 'One Way',
//            'round_trip' => 'Round Trip',
//            'rate' => 'Rate',
            'placeholder' => [
                'negotiation_notes' => 'Example: I am willing to discuss the price if the student is an orphan, has many siblings, or the distance from home is less than 3km.'
            ],
            'below_content' => [
                'one_way_fee_amount' => 'Leave blank if one-way trips are not provided.'
            ],
            'section' => [
                'fee_structure' => 'Fee Structure',
            ]
        ],
        'table' => [
            'capacity_progress_bar' => [
//                'empty' => 'Full',
//                'low' => 'Only :count seats left',
//                'high' => ':count seats still available',
            ]
        ],
    ],
    'route_trips' => [
        'label' => 'Route Trip',
        'label_plural' => 'Route Trips',
        'to_school' => 'Trip to School',
        'from_school' => 'Trip from School',
        'form' => [
            'to_school_description' => 'Stop Sequence (To School)',
            'from_school_description' => 'Stop Sequence (From School)',
        ],
        'table' => [
            'route_trips' => [
                'location' => 'Location',
                'eta' => 'Estimated Time of Arrival (ETA)',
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
        'plate_no' => 'Registration No.',
        'type' => 'Vehicle Type',
        'seat_capacity' => 'Seat Capacity',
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
