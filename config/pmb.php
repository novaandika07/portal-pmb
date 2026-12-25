<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Akun Admin Seeder
    |--------------------------------------------------------------------------
    |
    | Kredensial admin dibaca dari file .env agar tidak ditulis di dalam
    | kode atau seeder.
    |
    */

    'admin' => [
        'name' => env('ADMIN_NAME', 'Admin PMB'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Daftar Program Studi
    |--------------------------------------------------------------------------
    |
    | Sumber data untuk bagian Program Studi di halaman publik sekaligus
    | daftar pilihan validasi pada kolom study_program di form minat.
    |
    */

    'study_programs' => [
        [
            'name' => 'Teknik Informatika',
            'level' => 'S1',
            'accreditation' => 'UNGGUL',
            'degree' => 'Gelar Sarjana Komputer (S.Kom.)',
            'description' => 'Mempelajari kecerdasan buatan, rekayasa perangkat lunak skala besar, keamanan siber, dan infrastruktur komputasi awan.',
            'icon' => 'terminal',
            'highlighted' => false,
        ],
        [
            'name' => 'Sistem Informasi',
            'level' => 'S1',
            'accreditation' => 'UNGGUL',
            'degree' => 'Gelar Sarjana Sistem Informasi (S.SI.)',
            'description' => 'Menjembatani teknologi informasi dan strategi bisnis melalui arsitektur enterprise, analitika data, dan manajemen produk digital.',
            'icon' => 'analytics',
            'highlighted' => true,
        ],
        [
            'name' => 'Teknik Elektro',
            'level' => 'S1',
            'accreditation' => 'UNGGUL',
            'degree' => 'Gelar Sarjana Teknik (S.T.)',
            'description' => 'Berfokus pada sistem tertanam, robotika dan otomasi industri, telekomunikasi cerdas, serta teknologi energi terbarukan.',
            'icon' => 'memory',
            'highlighted' => false,
        ],
    ],

];
