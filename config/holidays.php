<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Company Holidays
    |--------------------------------------------------------------------------
    |
    | Daftar tanggal libur perusahaan/nasional.
    | Format: 'Y-m-d' (misal: '2026-01-01')
    | 
    | Tanggal-tanggal ini akan di-skip saat auto-mark alpha,
    | jadi karyawan yang gak absen di tanggal ini TIDAK akan di-mark alpha.
    |
    */

    'holidays' => [
        // === 2026 National Holidays Indonesia ===
        
        // Tahun Baru
        '2026-01-01',
        
        // Tahun Baru Imlek
        '2026-02-17',
        
        // Isra Mi'raj
        '2026-02-28',
        
        // Nyepi (Tahun Baru Saka)
        '2026-03-19',
        
        // Wafat Isa Al-Masih (Jumat Agung)
        '2026-04-03',
        
        // Hari Buruh Internasional
        '2026-05-01',
        
        // Kenaikan Isa Al-Masih
        '2026-05-14',
        
        // Hari Raya Waisak
        '2026-06-01',
        
        // Hari Lahir Pancasila
        '2026-06-01',
        
        // Idul Adha (estimated - bisa berubah sesuai kalender hijriah)
        '2026-06-16',
        
        // Tahun Baru Islam 1448 H
        '2026-07-07',
        
        // Hari Kemerdekaan RI
        '2026-08-17',
        
        // Maulid Nabi Muhammad SAW
        '2026-09-15',
        
        // Hari Natal
        '2026-12-25',
        
        // Cuti bersama (biasanya diumumkan pemerintah)
        // Tambahkan manual sesuai SKB 3 Menteri
        // '2026-04-02', // Cuti bersama Idul Fitri
        // '2026-12-24', // Cuti bersama Natal
        
        // === Custom Company Holidays ===
        // Tambahkan libur khusus perusahaan di sini
        // '2026-12-31', // Company anniversary
    ],

    /*
    |--------------------------------------------------------------------------
    | Weekend Days
    |--------------------------------------------------------------------------
    |
    | Hari libur akhir pekan perusahaan.
    | 0 = Sunday, 1 = Monday, ..., 6 = Saturday
    |
    | Default: [0, 6] (Sabtu & Minggu)
    | 
    | Jika perusahaan libur hanya Minggu:
    | 'weekend_days' => [0]
    |
    */

    'weekend_days' => [
        0, // Sunday
        6, // Saturday
    ],
];
