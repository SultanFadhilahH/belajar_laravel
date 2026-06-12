<?php
// File: routes/web.php

use Illuminate\Support\Facades\Route;

// Halaman Beranda
Route::get('/', function () {
    $fitur = [
        ['icon' => '🚀', 'judul' => 'MVC Architecture', 'desc' => 'Struktur kode yang rapi dan terorganisir'],
        ['icon' => '🗄️', 'judul' => 'Eloquent ORM',     'desc' => 'Akses database dengan cara yang elegan'],
        ['icon' => '🎨', 'judul' => 'Blade Template',   'desc' => 'Template engine yang powerful dan fleksibel'],
        ['icon' => '🔐', 'judul' => 'Security',         'desc' => 'Fitur keamanan bawaan yang komprehensif'],
        ['icon' => '⚡', 'judul' => 'Artisan CLI',      'desc' => 'Command line tool untuk produktivitas'],
        ['icon' => '📦', 'judul' => 'Package Ecosystem', 'desc' => 'Ribuan paket siap pakai dari Composer'],
    ];
    return view('pages.home', compact('fitur'));
})->name('home');


// Halaman Tentang
Route::get('/tentang', function () {
    $tim = [
        ['nama' => 'Dina Budhi Utami, M.T.', 'peran' => 'Dosen Pengampu', 'foto' => null],
        ['nama' => 'Firayza',          'peran' => 'Asisten Lab',    'foto' => null],
        ['nama' => 'Fahmy',           'peran' => 'Asisten Lab',    'foto' => null],
    ];
    return view('pages.tentang', compact('tim'));
})->name('tentang');

// Halaman Kontak
Route::get('/kontak', function () {
    return view('pages.kontak');
})->name('kontak');

// Halaman Portofolio
Route::get('/portofolio', function () {
    return view('pages.portofolio');
})->name('portofolio');

// Halaman Blog
Route::get('/blog', function () {
    $artikel = [
        [
            'judul'     => 'Mengenal Laravel 13: Framework PHP Terpopuler',
            'tanggal'   => '01 Juni 2026',
            'ringkasan' => 'Laravel 13 hadir dengan berbagai fitur baru yang memudahkan pengembangan aplikasi web modern. Mulai dari peningkatan performa hingga fitur-fitur keamanan terbaru.',
        ],
        [
            'judul'     => 'Blade Template Engine: Tips & Trik',
            'tanggal'   => '03 Juni 2026',
            'ringkasan' => 'Blade adalah template engine bawaan Laravel yang sangat powerful. Artikel ini membahas sintaks-sintaks Blade yang wajib kamu kuasai sebagai developer Laravel.',
        ],
        [
            'judul'     => 'Eloquent ORM: Cara Mudah Kelola Database',
            'tanggal'   => '05 Juni 2026',
            'ringkasan' => 'Eloquent ORM memungkinkan kamu berinteraksi dengan database menggunakan objek PHP. Pelajari cara membuat model, relasi, dan query yang efisien.',
        ],
        [
            'judul'     => 'Bootstrap 5 + Laravel: Kombinasi yang Sempurna',
            'tanggal'   => '07 Juni 2026',
            'ringkasan' => 'Integrasi Bootstrap 5 ke dalam proyek Laravel sangat mudah dengan bantuan Vite. Artikel ini memandu kamu dari instalasi hingga kustomisasi tema.',
        ],
    ];
    return view('pages.blog', compact('artikel'));
})->name('blog');
