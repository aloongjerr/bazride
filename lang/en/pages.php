<?php

return [
    'provider_information_register' => [
        'title' => 'Provider Information',
        'subheading' => 'Official provider details that will appear on invoices issued to guardians',
        'form_note' => 'Fields marked with <span style="color:red;">*</span> are required.',
        'form' => [
            'type_explain' => [
                'individual' => 'For provider who only own one vehicle and act as the main driver.',
                'organisation' => 'For provider that own and manage multiple vehicles and have multiple drivers.',
            ],
            'address_placeholder' => "Address line 1,\nAddress line 2,",
            'tnc_acceptance' => 'By clicking ‘Continue’, you acknowledge that you have read, understood, and agree to our <a class="text-info" href=":terms_providers_link" target="_blank" title=":terms_providers_title">:terms_providers_title</a>.'
        ],
        'notification' => [
            'title' => 'Saved',
            'body' => 'Provider information is successfully saved.'
        ]
    ],
    'guardian_information_register' => [
        'title' => 'Guardian Information',
        'subheading' => 'Official guardian details that will appear on invoices issued by providers',
        'form_note' => 'Fields marked with <span style="color:red;">*</span> are required.',
        'form' => [
            'address_placeholder' => "Address line 1,\nAddress line 2,",
            'tnc_acceptance' => 'By clicking ‘Continue’, you acknowledge that you have read, understood, and agree to our <a class="text-info" href=":terms_providers_link" target="_blank" title=":terms_providers_title">:terms_providers_title</a>.'
        ],
        'notification' => [
            'title' => 'Saved',
            'body' => 'Guardian information is successfully saved.'
        ]
    ],
    'legal_documents' => [
        'terms_providers' => [
            'title' => 'Terms for Providers',
            'subheading' => 'Platform Terms of Use for School Bus Operators',
        ],
        'terms_users' => [
            'title' => 'Terms for Users',
            'subheading' => 'Platform Terms of Use for School Bus Operators',
        ],
    ]
];
