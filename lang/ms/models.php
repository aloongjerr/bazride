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
    'guardian' => [
        'label' => 'Penjaga',
        'label_plural' => 'Penjaga',
        'address' => 'Alamat',
        'postcode' => 'Poskod',
        'city' => 'Bandar',
        'state' => 'Negeri',
        'phone' => 'No. Telefon',
    ],
    'students' => [
        'label' => [
            'default' => 'Pelajar',
            'guardian' => 'Anak',
        ],
        'label_plural' => [
            'default' => 'Pelajar',
            'guardian' => 'Anak Saya',
        ],
        'label_navigation' => [
            'default' => 'Pelajar',
            'guardian' => 'Anak Saya',
        ],
        'photo' => 'Gambar',
        'name' => 'Nama',
        'identity_type' => 'Jenis Identiti',
        'identity_no' => 'No. IC / No. Passport',
        'gender' => 'Jantina',
    ],
    'locations' => [
        'label' => 'Lokasi',
        'label_plural' => 'Lokasi',
        'name' => 'Nama Kawasan',
        'type' => 'Jenis',
        'postcode' => 'Poskod',
        'city' => 'Bandar',
        'state' => 'Negeri',
        'form' => [
            'name' => [
                'placeholder' => 'Contoh: Taman Baiduri / Perumahan Awam 2',
            ]
        ]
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
        'label_navigation' => [
            'guardian' => 'Cari Pengusaha'
        ],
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
        'label_navigation' => 'Laluan Saya',
        'name' => 'Nama',
        'location_id' => 'Lokasi Pengambilan',
        'destination_id' => 'Destinasi',
        'one_way_fee_amount' => 'Yuran perjalanan Sehala',
        'round_trip_fee_amount' => 'Yuran perjalanan Pergi Balik',
        'negotiation_notes' => 'Nota Rundingan',
        'remarks' => 'Arahan Tambahan',
        'form' => [
            'name' => 'Nama Laluan',
            'is_negotiable' => 'Harga boleh dirunding',
//            'additional_instruction' => 'Contoh: Murid perlu menunggu di pondok pengawal.',
            'placeholder' => [
                'negotiation_notes' => 'Contoh: Saya sedia berbincang harga jika pelajar adalah anak yatim, ada ramai adik-beradik, atau jarak rumah bawah 3km.',
                'remarks' => 'Contoh: Pemandu akan mengambil penumpang di perhentian bas bertentangan dengan Kedai Runcit Ali.',
            ],
            'below_content' => [
                'one_way_fee_amount' => 'Biarkan kosong jika perjalanan sehala tidak disediakan.'
            ],
            'section' => [
                'route_information' => 'Maklumat Laluan',
                'fee_structure' => 'Struktur Yuran',
            ]
        ],
        'table' => [
            'na' => 'Tidak Disediakan',
            'capacity_progress_bar' => [
//                'empty' => 'Penuh',
//                'low' => 'Tinggal :count tempat duduk',
//                'high' => ':count tempat duduk masih tersedia',
            ]
        ],
        'infolist' => [
            'sections' => [
                'route_information' => [
                    'label' => 'Maklumat Laluan',
                ],
                'vehicle_information' => [
                    'label' => 'Maklumat Kenderaan',
                ],
                'route_stops' => [
                    'label' => 'Hentian Laluan',
                ],
                'passengers_information' => [
                    'label' => 'Maklumat Penumpang',
                ],
            ]
        ]
    ],
    'route_schedules' => [
        'label' => 'Jadual Laluan',
        'label_plural' => 'Jadual Laluan',
        'label_navigation' => 'Jadual Laluan',
        'name' => 'Name',
        'session' => 'Session',
        'form' => [
            'placeholder' => [
                'name' => 'Contoh: Sesi persekolahan pagi.'
            ]
        ],
        'table' => [
        ],
        'navigation' => [
            'edit' => [
                'label' => 'Maklumat Utama',
            ],
        ]
    ],
    'route_schedule_segments' => [
        'label' => 'Segmen Jadual Laluan',
        'label_plural' => 'Segmen Jadual Laluan',
        'segment' => 'Segmen',
    ],
    'route_schedule_stops' => [
        'label' => 'Hentian Pengambilan & Penghantaran',
        'label_plural' => 'Hentian Pengambilan & Penghantaran',
        'segment' => [
            'label' => 'Segmen Perjalanan',
            'to_school' => 'Perjalanan ke Sekolah',
            'from_school' => 'Perjalanan dari Sekolah',
        ],
        'form' => [
        ],
        'table' => [
        ],
    ],
    'route_subscriptions' => [
        'label' => [
            'default' => 'Pelanggan',
            'guardian' => 'Langganan',
        ],
        'label_plural' => [
            'default' => 'Pelanggan',
            'guardian' => 'Langganan',
        ],
        'label_navigation' => [
            'default' => 'Pelanggan Laluan',
            'guardian' => 'Langganan Saya',
        ],
        'form' => [
            'guardian' => [
                'student_id' => 'Pilih anak',
                'destination' => 'Sekolah',
                'location' => 'Kawasan Pengambilan',
            ]
        ]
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
        'label_navigation' => 'Kenderaan',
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
            'name_placeholder' => 'Example: Van A',
            'plate_no' => 'No. Pendaftaran Kenderaan',
            'plate_number_placeholder' => 'Contoh: WYG 5690',
        ],
        'table' => [
            'seat_capacity' => ':count tempat duduk',
        ]
    ],
];
