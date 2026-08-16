<?php

return [
    'GenderEnum' => [
        'm' => 'Lelaki',
        'f' => 'Perempuan',
    ],
    'LocationTypeEnum' => [
        'pickup_drop' => 'Lokasi Pengambilan/Penghantaran',
        'school' => 'Dari Sekolah',
    ],
    'RouteSubscriptionStatusEnum' => [
        'guardian_draft' => 'Draf',
        'provider_draft' => 'Draf',
        'pending_guardian_acceptance' => 'Pending acceptance (Guardian)',
        'pending_provider_acceptance' => 'Pending acceptance (Provider)',
        'negotiation_requested' => [
            'guardian' => 'Negotiation Requested: Pending provider approval',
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
        'to_school' => 'Pergi Sekolah',
        'from_school' => 'Balik Sekolah',
        'round_trip' => 'Pergi & Balik Sekolah',
        'route_finder' => [
            'to_school' => 'Pergi ke sekolah',
            'from_school' => 'Pulang dari sekolah',
            'round_trip' => 'Pergi dan balik sekolah',
        ]
    ],
    'StudentIdentityTypeEnum' => [
        'ic' => 'IC Malaysia',
        'passport' => 'Pasport',
    ],
    'StudentStatusEnum' => [
        'active' => 'Actif',
        'suspended' => 'Digantung',
        'pending_verification' => 'Menunggu pengesahan penjaga',
    ],
];
