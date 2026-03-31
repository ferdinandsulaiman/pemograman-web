<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $data = [
        'title' => 'Sistem Informasi Perpustakaan Online',
        'subtitle' => 'Membaca, Meminjam, dan Menemukan Buku dengan Mudah',
        'features' => [
            ['icon' => 'bi-book', 'title' => 'Koleksi Lengkap', 'desc' => 'Ribuan buku fisik dan digital siap dibaca.'],
            ['icon' => 'bi-clock-history', 'title' => 'Akses 24/7', 'desc' => 'Akses layanan perpustakaan digital kapan saja.'],
            ['icon' => 'bi-journal-check', 'title' => 'Peminjaman Mudah', 'desc' => 'Proses peminjaman dan pengembalian yang cepat.'],
        ],
        'stats' => [
            ['count' => '5000+', 'label' => 'Buku Tersedia'],
            ['count' => '1200+', 'label' => 'Anggota Aktif'],
            ['count' => '300+', 'label' => 'E-Book'],
        ]
    ];
    return view('home', $data);
});
