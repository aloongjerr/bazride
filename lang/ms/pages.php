<?php

return [
    'provider_information_register' => [
        'title' => 'Maklumat Pengusaha',
        'subheading' => 'Butiran rasmi pengusaha yang akan dipaparkan pada invois yang dikeluarkan kepada penjaga',
        'form_note' => 'Ruangan yang ditandakan dengan <span style="color:red;">*</span> adalah wajib diisi.',
        'form' => [
            'type_explain' => [
                'individual' => 'Untuk pengusaha yang hanya memiliki satu kenderaan dan bertindak sebagai pemandu utama.',
                'organisation' => 'Untuk pengusaha yang memiliki dan menguruskan beberapa kenderaan serta mempunyai beberapa pemandu.',
            ],
            'address_placeholder' => "Alamat baris 1,\nAlamat baris 2,",
            'tnc_acceptance' => 'Dengan mengklik ‘Teruskan’, anda mengesahkan bahawa anda telah membaca, memahami, dan bersetuju dengan <a class="text-info" href=":terms_providers_link" target="_blank" title=":terms_providers_title">:terms_providers_title</a> kami.'
        ],
        'notification' => [
            'title' => 'Disimpan',
            'body' => 'Maklumat pengusaha berjaya disimpan.'
        ]
    ],
    'guardian_information_register' => [
        'title' => 'Maklumat Penjaga',
        'subheading' => 'Butiran rasmi penjaga yang akan dipaparkan pada invois yang dikeluarkan oleh pengusaha',
        'form_note' => 'Ruangan yang ditandakan dengan <span style="color:red;">*</span> adalah wajib diisi.',
        'form' => [
            'address_placeholder' => "Alamat baris 1,\nAlamat baris 2,",
            'tnc_acceptance' => 'Dengan mengklik ‘Teruskan’, anda mengesahkan bahawa anda telah membaca, memahami, dan bersetuju dengan <a class="text-info" href=":terms_providers_link" target="_blank" title=":terms_providers_title">:terms_providers_title</a> kami.'
        ],
        'notification' => [
            'title' => 'Disimpan',
            'body' => 'Maklumat pengusaha berjaya disimpan.'
        ]
    ],
    'legal_documents' => [
        'terms_providers' => [
            'title' => 'Terms for Providers',
            'subheading' => 'Terma Penggunaan Platform untuk Pengusaha Bas Sekolah',
        ],
        'terms_users' => [
            'title' => 'Terms for Users',
            'subheading' => 'Terma Penggunaan Platform untuk Pengusaha Bas Sekolah',
        ],
    ]
];
