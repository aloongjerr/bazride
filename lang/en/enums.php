<?php

return [
    'GenderEnum' => [
        'm' => 'Male',
        'f' => 'Female',
    ],
    'LocationTypeEnum' => [
        'pickup_drop' => 'Pickup/Drop-off location',
        'school' => 'From School',
    ],
    'RouteSubscriptionStatusEnum' => [
        'guardian_draft' => 'Draft',
        'provider_draft' => 'Draft',
        'pending_guardian_acceptance' => 'Pending acceptance (Guardian)',
        'pending_provider_acceptance' => 'Pending acceptance (Provider)',
        'negotiation_requested' => [
            'guardian' => 'Negotiation Requested: Pending provider approval',
            'nakhoda' => 'Negotiation Requested: Pending provider approval',
            'provider' => 'Negotiation Requested: Pending approval',
        ],
        'active' => 'Active',
        'transferred' => 'Transferred',
        'cancelled' => 'Cancelled',
        'terminated' => 'Terminated',
    ],
    'RouteSubscriptionInitiatorEnum' => [
        'provider' => 'Provider',
        'guardian' => 'Guardian',
    ],
    'RouteSubscriptionTypeEnum' => [
        'to_school' => 'Go to School',
        'from_school' => 'Back from School',
        'round_trip' => 'Round Trip to School',
        'route_finder' => [
            'to_school' => 'Going to School',
            'from_school' => 'Returning from School',
            'round_trip' => 'Both ways',
        ]
    ],
    'StudentIdentityTypeEnum' => [
        'ic' => 'Malaysian IC',
        'passport' => 'Passport',
    ],
    'StudentStatusEnum' => [
        'active' => 'Active',
        'suspended' => 'Suspended',
        'pending_verification' => 'Waiting for guardian confirmation',
    ],
];
