<?php

return [
    'destinations' => [
        'label' => 'Destinasi',
        'label_plural' => 'Destinasi',
        'name' => 'Nama Sekolah',
        'area' => 'Kawasan',
        'postcode' => 'Poskod',
        'city' => 'Bandar',
        'state' => 'Negeri',
        'form' => [
            'name_placeholder' => 'Contoh: SK Taiping',
        ]
    ],
    'fetch_areas' => [
        'label' => 'Kawasan Ambilan',
        'label_plural' => 'Kawasan Ambilan',
        'name' => 'Nama',
        'area' => 'Kawasan',
        'postcode' => 'Poskod',
        'city' => 'Bandar',
        'state' => 'Negeri',
        'form' => [
            'name_placeholder' => 'Contoh: Taman Rimbun Selatan',
        ]
    ],
    'locations' => [
        'label' => 'Lokasi',
        'label_plural' => 'Lokasi',
        'name' => 'Nama',
        'type' => 'Jenis',
        'postcode' => 'Poskod',
        'city' => 'Bandar',
        'state' => 'Negeri',
    ],
    'legal_documents' => [
        'label' => 'Legal Document',
        'label_plural' => 'Legal Documents',
        'name' => 'Nama',
        'content' => 'Kandungan',
        'started_at' => 'Tarikh Kuatkuasa',
        'deleted_at' => 'Hingga',
    ],
    'providers' => [
        'label' => 'Pengusaha',
        'label_plural' => 'Pengusaha',
        'type' => 'Jenis Akaun',
        'business_name' => 'Nama Perniagaan',
        'ssm' => 'No. SSM',
        'address' => 'Alamat',
        'postcode' => 'Poskod',
        'city' => 'Bandar',
        'state' => 'Negeri',
        'phone' => 'No. Telefon',
        'fax' => 'No. Faks',
        'website' => 'URL Laman Web',
    ],
    'routes' => [
        'label' => 'Laluan',
        'label_plural' => 'Laluan',
        'name' => 'Nama',
        'vehicle_id' => 'Kenderaan',
        'one_way_fee_amount' => 'Yuran perjalanan Sehala',
        'round_trip_fee_amount' => 'Yuran perjalanan Pergi Balik',
//        'display_name' => '<span>:destination</span> <x-fas-arrow-right-arrow-left height="16px" class="display-name-icon" /> <span>:fetch_area</span>',
//        'destination' => 'Sekolah Destinasi',
//        'fetch_area' => 'Kawasan Ambilan',
//        'fee_structure' => 'Kadar Bulanan',
//        'capacity' => 'Jumlah Tempat Duduk (Kapasiti)',
//        'pickup_time' => 'Jadual Waktu Ambilan',
//        'additional_instruction' => 'Arahan / Nota Tambahan',
        'form' => [
            'name' => 'Nama Laluan',
            'is_negotiable' => 'Harga boleh dirunding',
            'negotiation_notes' => 'Nota Rundingan',
//            'additional_instruction' => 'Contoh: Murid perlu menunggu di pondok pengawal.',
//            'trip_type' => 'Jenis Perjalanan',
//            'one_way' => 'Sehala',
//            'round_trip' => 'Pergi & Balik',
//            'rate' => 'Kadar',
            'placeholder' => [
                'negotiation_notes' => 'Contoh: Saya sedia berbincang harga jika pelajar adalah anak yatim, ada ramai adik-beradik, atau jarak rumah bawah 3km.'
            ],
            'below_content' => [
                'one_way_fee_amount' => 'Biarkan kosong jika perjalanan sehala tidak disediakan.'
            ],
            'section' => [
                'fee_structure' => 'Struktur Yuran',
            ]
        ],
        'table' => [
            'capacity_progress_bar' => [
//                'empty' => 'Penuh',
//                'low' => 'Tinggal :count tempat duduk',
//                'high' => ':count tempat duduk masih tersedia',
            ]
        ],
    ],
    'route_trips' => [
        'label' => 'Perjalanan Laluan',
        'label_plural' => 'Perjalanan Laluan',
        'to_school' => 'Laluan ke Sekolah',
        'from_school' => 'Laluan dari Sekolah',
        'form' => [
            'to_school_description' => 'Urutan Hentian (Ke Sekolah)',
            'from_school_description' => 'Urutan Hentian (Dari Sekolah)',
        ],
        'table' => [
            'route_trips' => [
                'location' => 'Lokasi',
                'eta' => 'Anggaran Masa Ketibaan (ETA)',
            ]
        ],
    ],
    'users' => [
        'label' => 'Pengguna',
        'label_plural' => 'Pengguna',
        'admin_name' => 'Nama Pengurus',
        'name' => 'Nama',
        'email' => 'E-mel',
    ],
    'vehicles' => [
        'label' => 'Kenderaan',
        'label_plural' => 'Kenderaan',
        'plate_no' => 'No. Pendaftaran',
        'type' => 'Jenis Kenderaan',
        'seat_capacity' => 'Kapasiti Tempat Duduk',
        'enums' => [
            'type' => [
                'van' => 'Van',
                'school_van' => 'Van Sekolah',
                'bus' => 'Bas',
                'mini_bus' => 'Bas Mini',
            ],
            'status' => [
                'active' => 'Aktif',
                'unavailable' => 'Tidak Aktif',
                'maintenance' => 'Dalam Penyelenggaraan',
            ]
        ],
        'form' => [
            'plate_number_placeholder' => 'Contoh: WYG 5690',
        ],
        'table' => [
            'seat_capacity' => ':count tempat duduk',
        ]
    ],
];
