{{-- resources/views/pages/kontak.blade.php --}}
@extends('layouts.app')
@section('title', 'Kontak')

@section('content')

    <x-breadcrumb>
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
        <li class="breadcrumb-item active">Kontak</li>
    </x-breadcrumb>

    <h1 class="display-6 fw-bold mb-1">Hubungi Kami</h1>
    <p class="text-muted mb-4">Ada pertanyaan atau masukan? Kirimkan pesan kepada kami.</p>
    <hr class="mb-4">

    <div class="row g-4">

        {{-- Form Kontak --}}
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header fw-bold">📨 Kirim Pesan</div>
                <div class="card-body">
                    {{-- Form tampilan saja, belum berfungsi --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" class="form-control" placeholder="Masukkan nama lengkap Anda">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat Email</label>
                        <input type="email" class="form-control" placeholder="contoh@email.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Subjek</label>
                        <input type="text" class="form-control" placeholder="Subjek pesan">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pesan</label>
                        <textarea class="form-control" rows="5" placeholder="Tulis pesan Anda di sini..."></textarea>
                    </div>
                    <x-button variant="danger" type="button">Kirim Pesan</x-button>
                </div>
            </div>
        </div>

        {{-- Info Kontak --}}
        <div class="col-md-5">
            <div class="card shadow-sm h-100">
                <div class="card-header fw-bold">📍 Informasi Kontak</div>
                <div class="card-body">
                    <p>📧 <strong>Email:</strong><br>sultanfadhilahifumbdg@gmail.com</p>
                    <p>📞 <strong>Telepon:</strong><br>0812-3456-7890</p>
                    <p>🏢 <strong>Alamat:</strong><br>Kab. Bandung, Jawa Barat</p>
                    <p>🕐 <strong>Jam Operasional:</strong><br>Senin – Jumat, 08.00 – 17.00 WIB</p>
                </div>
            </div>
        </div>

    </div>

@endsection
