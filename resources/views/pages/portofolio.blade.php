{{-- resources/views/pages/portofolio.blade.php --}}
@extends('layouts.app')
@section('title', 'Portofolio')

@section('content')

    {{-- Breadcrumb --}}
    <x-breadcrumb>
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
        <li class="breadcrumb-item active">Portofolio</li>
    </x-breadcrumb>

    <h1 class="display-6 fw-bold mb-1">Portofolio Proyek</h1>
    <p class="text-muted mb-4">Kumpulan proyek yang telah diselesaikan selama belajar Laravel.</p>
    <hr class="mb-4">

    @php
        $proyek = [
            [
                'judul'      => 'Website Profil Mahasiswa',
                'teknologi'  => 'Laravel 13 + Bootstrap 5',
                'deskripsi'  => 'Website profil pribadi dengan halaman beranda, tentang, portofolio, dan kontak. Menggunakan Blade Template dan layout inheritance.',
                'badge'      => 'Selesai',
                'badge_color'=> 'success',
                'icon'       => '🎓',
            ],
            [
                'judul'      => 'Aplikasi CRUD Mahasiswa',
                'teknologi'  => 'Laravel 13 + MySQL',
                'deskripsi'  => 'Aplikasi manajemen data mahasiswa dengan fitur Create, Read, Update, Delete menggunakan Eloquent ORM dan validasi form.',
                'badge'      => 'Dalam Proses',
                'badge_color'=> 'warning',
                'icon'       => '📋',
            ],
            [
                'judul'      => 'Blog Sederhana',
                'teknologi'  => 'Laravel 13 + Blade',
                'deskripsi'  => 'Platform blog dengan fitur menulis artikel, kategori, dan komentar. Menggunakan relasi Eloquent one-to-many.',
                'badge'      => 'Perencanaan',
                'badge_color'=> 'info',
                'icon'       => '✍️',
            ],
            [
                'judul'      => 'REST API Produk',
                'teknologi'  => 'Laravel 13 + Sanctum',
                'deskripsi'  => 'API endpoint untuk manajemen produk dengan autentikasi token menggunakan Laravel Sanctum.',
                'badge'      => 'Perencanaan',
                'badge_color'=> 'info',
                'icon'       => '🔌',
            ],
            [
                'judul'      => 'Dashboard Admin',
                'teknologi'  => 'Laravel 13 + Bootstrap 5',
                'deskripsi'  => 'Dashboard admin lengkap dengan statistik, tabel data, grafik, dan manajemen pengguna.',
                'badge'      => 'Perencanaan',
                'badge_color'=> 'secondary',
                'icon'       => '📊',
            ],
            [
                'judul'      => 'Sistem Autentikasi',
                'teknologi'  => 'Laravel Breeze',
                'deskripsi'  => 'Sistem login, register, lupa password, dan verifikasi email menggunakan Laravel Breeze starter kit.',
                'badge'      => 'Perencanaan',
                'badge_color'=> 'secondary',
                'icon'       => '🔐',
            ],
        ];
    @endphp

    <div class="row g-4">
        @foreach ($proyek as $p)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span style="font-size: 2rem;">{{ $p['icon'] }}</span>
                            <x-badge :color="$p['badge_color']">{{ $p['badge'] }}</x-badge>
                        </div>
                        <h5 class="card-title fw-bold">{{ $p['judul'] }}</h5>
                        <p class="text-muted small mb-2">🛠 {{ $p['teknologi'] }}</p>
                        <p class="card-text">{{ $p['deskripsi'] }}</p>
                    </div>
                    <div class="card-footer bg-transparent">
                        <x-button variant="outline-primary" type="button">Lihat Detail</x-button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

@endsection

@push('styles')
    <style>
        .card { transition: transform 0.25s ease, box-shadow 0.25s ease; }
        .card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important; }
    </style>
@endpush
