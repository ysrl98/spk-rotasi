<?php

return [
    'list' => [
        'Ilmu Hukum',
        'Teknik Informatika / Ilmu Komputer',
        'Sistem Informasi',
        'Akuntansi / Keuangan',
        'Manajemen / Administrasi',
        'Administrasi Negara / Publik',
        'Ilmu Pemerintahan',
        'Kriminologi',
        'Psikologi',
        'Ilmu Komunikasi',
        'Hubungan Internasional',
        'Ekonomi Pembangunan',
        'Teknik Sipil',
        'Teknik Elektro',
        'Statistika / Matematika',
        'Kedokteran / Kesehatan Masyarakat',
        'Sastra / Bahasa Inggris',
        'Ilmu Pendidikan / Keguruan',
        'Pertanian / Agribisnis',
        'IPA / IPS / Umum',
    ],
    'levels' => [
        'SMA/SMK' => [
            'IPA',
            'IPS',
            'Administrasi Perkantoran',
            'Akuntansi',
            'Teknik Komputer & Jaringan (TKJ)',
            'Rekayasa Perangkat Lunak (RPL)',
            'Multimedia',
        ],
        'D3' => [
            'D3 Kejaksaan / Hukum',
            'D3 Administrasi Perkantoran',
            'D3 Akuntansi / Perpajakan',
            'D3 Teknik Informatika / Komputer',
            'D3 Manajemen',
        ],
        'S1' => [
            'S1 Ilmu Hukum',
            'S1 Teknik Informatika / Ilmu Komputer',
            'S1 Sistem Informasi',
            'S1 Akuntansi',
            'S1 Manajemen',
            'S1 Administrasi Negara / Publik',
            'S1 Ilmu Pemerintahan',
            'S1 Kriminologi',
            'S1 Psikologi',
            'S1 Ilmu Komunikasi',
            'S1 Hubungan Internasional',
            'S1 Ekonomi Pembangunan',
        ],
        'S2' => [
            'S2 Magister Hukum',
            'S2 Magister Kenotariatan',
            'S2 Magister Manajemen',
            'S2 Magister Administrasi Publik',
            'S2 Magister Teknologi Informasi',
        ],
        'S3' => [
            'S3 Doktor Ilmu Hukum',
            'S3 Doktor Manajemen',
            'S3 Doktor Ilmu Administrasi',
        ],
    ],
    'mapping' => [
        // SMA/SMK
        'IPA' => 'IPA / IPS / Umum',
        'IPS' => 'IPA / IPS / Umum',
        'Administrasi Perkantoran' => 'Administrasi Negara / Publik',
        'Akuntansi' => 'Akuntansi / Keuangan',
        'Teknik Komputer & Jaringan (TKJ)' => 'Teknik Informatika / Ilmu Komputer',
        'Rekayasa Perangkat Lunak (RPL)' => 'Teknik Informatika / Ilmu Komputer',
        'Multimedia' => 'Teknik Informatika / Ilmu Komputer',
        
        // D3
        'D3 Kejaksaan / Hukum' => 'Ilmu Hukum',
        'D3 Administrasi Perkantoran' => 'Administrasi Negara / Publik',
        'D3 Akuntansi / Perpajakan' => 'Akuntansi / Keuangan',
        'D3 Teknik Informatika / Komputer' => 'Teknik Informatika / Ilmu Komputer',
        'D3 Manajemen' => 'Manajemen / Administrasi',
        
        // S1
        'S1 Ilmu Hukum' => 'Ilmu Hukum',
        'S1 Teknik Informatika / Ilmu Komputer' => 'Teknik Informatika / Ilmu Komputer',
        'S1 Sistem Informasi' => 'Sistem Informasi',
        'S1 Akuntansi' => 'Akuntansi / Keuangan',
        'S1 Manajemen' => 'Manajemen / Administrasi',
        'S1 Administrasi Negara / Publik' => 'Administrasi Negara / Publik',
        'S1 Ilmu Pemerintahan' => 'Ilmu Pemerintahan',
        'S1 Kriminologi' => 'Kriminologi',
        'S1 Psikologi' => 'Psikologi',
        'S1 Ilmu Komunikasi' => 'Ilmu Komunikasi',
        'S1 Hubungan Internasional' => 'Hubungan Internasional',
        'S1 Ekonomi Pembangunan' => 'Ekonomi Pembangunan',
        
        // S2
        'S2 Magister Hukum' => 'Ilmu Hukum',
        'S2 Magister Kenotariatan' => 'Ilmu Hukum',
        'S2 Magister Manajemen' => 'Manajemen / Administrasi',
        'S2 Magister Administrasi Publik' => 'Administrasi Negara / Publik',
        'S2 Magister Teknologi Informasi' => 'Teknik Informatika / Ilmu Komputer',
        
        // S3
        'S3 Doktor Ilmu Hukum' => 'Ilmu Hukum',
        'S3 Doktor Manajemen' => 'Manajemen / Administrasi',
        'S3 Doktor Ilmu Administrasi' => 'Administrasi Negara / Publik',
    ]
];
