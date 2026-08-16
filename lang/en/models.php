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
    'guardians' => [
        'label' => 'Guardian',
        'label_plural' => 'Guardians',
        'address' => 'Address',
        'postcode' => 'Postcode',
        'city' => 'City',
        'state' => 'State',
        'phone' => 'Phone No.',
    ],
    'students' => [
        'label' => [
            'default' => 'Student',
            'guardian' => 'Child',
        ],
        'label_plural' => [
            'default' => 'Students',
            'guardian' => 'Children',
        ],
        'label_navigation' => [
            'default' => 'Students',
            'guardian' => 'My Child',
        ],
        'photo' => 'Photo',
        'name' => 'Name',
        'identity_type' => 'Identity Type',
        'identity_no' => 'IC No. / Passport No.',
        'gender' => 'Gender',
    ],
    'locations' => [
        'label' => 'Location',
        'label_plural' => 'Locations',
        'name' => 'Area Name',
        'type' => 'Type',
        'postcode' => 'Postcode',
        'city' => 'City',
        'state' => 'State',
        'form' => [
            'name' => [
                'placeholder' => 'Example: Taman Baiduri / Perumahan Awam 2',
            ]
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
        'label_navigation' => [
            'default' => 'Providers',
            'guardian' => 'Provider Finder'
        ],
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
        'label_navigation' => 'My Routes',
        'name' => 'Name',
        'location_id' => 'Pickup Location',
        'destination_id' => 'Destination',
        'one_way_fee_amount' => 'One way trip Fee',
        'round_trip_fee_amount' => 'Round trip Fee',
        'negotiation_notes' => 'Negotiation Notes',
        'remarks' => 'Additional Instructions',
        'form' => [
            'name' => 'Route Name',
            'is_negotiable' => 'Price is negotiable',
//            'additional_instruction' => 'Example: Students should wait at the security guard post.',
            'placeholder' => [
                'negotiation_notes' => 'Example: I am willing to discuss the price if the student is an orphan, has many siblings, or the distance from home is less than 3km.',
                'remarks' => 'Example: The driver will pick up passengers at the bus stop opposite Kedai Runcit Ali.',
            ],
            'below_content' => [
                'one_way_fee_amount' => 'Leave blank if one-way trips are not provided.'
            ],
            'section' => [
                'route_information' => 'Route Information',
                'fee_structure' => 'Fee Structure',
            ]
        ],
        'table' => [
            'na' => 'Not Provided',
            'capacity_progress_bar' => [
//                'empty' => 'Full',
//                'low' => 'Only :count seats left',
//                'high' => ':count seats still available',
            ]
        ],
        'infolist' => [
            'sections' => [
                'route_information' => [
                    'label' => 'Route Information',
                ],
                'vehicle_information' => [
                    'label' => 'Vehicle Information',
                ],
                'route_stops' => [
                    'label' => 'Route Stops',
                ],
                'passengers_information' => [
                    'label' => 'Passengers Information',
                ],
            ]
        ]
    ],
    'route_schedules' => [
        'label' => 'Route Schedule',
        'label_plural' => 'Route Schedules',
        'label_navigation' => 'Route Schedules',
        'name' => 'Name',
        'session' => 'Session',
        'form' => [
            'placeholder' => [
                'name' => 'Example: Morning school session.'
            ]
        ],
        'table' => [
        ],
        'navigation' => [
            'edit' => [
                'label' => 'Main Information',
            ],
        ]
    ],
    'route_schedule_segments' => [
        'label' => 'Route Schedule Segment',
        'label_plural' => 'Route Schedule Segments',
        'segment' => 'Segment',
    ],
    'route_schedule_stops' => [
        'label' => 'Pickup & Drop Stop',
        'label_plural' => 'Pickup & Drop Stops',
        'segment' => [
            'label' => 'Trip Segment',
            'to_school' => 'Trip to School',
            'from_school' => 'Trip from School',
        ],
        'form' => [
        ],
        'table' => [
        ],
    ],
    'route_subscriptions' => [
        'label' => [
            'default' => 'Subscriber',
            'guardian' => 'Subscription',
        ],
        'label_plural' => [
            'default' => 'Subscribers',
            'guardian' => 'Subscriptions',
        ],
        'label_navigation' => [
            'default' => 'Route Subscriber',
            'guardian' => 'My Subscriptions',
        ],
        'form' => [
            'guardian' => [
                'student_id' => 'Select child',
                'destination' => 'School',
                'location' => 'Pickup Area',
            ]
        ]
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
        'label_navigation' => 'Vehicles',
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
            'plate_no' => 'Vehicle Registration No.',
            'plate_number_placeholder' => 'Example: WYG 5690',
        ],
        'table' => [
            'seat_capacity' => ':count seats',
        ]
    ],
];
