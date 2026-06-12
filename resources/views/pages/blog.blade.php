@extends('layouts.app')
@section('title', 'Blog')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4 fw-bold">Daftar Artikel Blog</h1>
    <hr class="mb-5">

    <div class="row">
        {{-- Proses perulangan array artikel dari route --}}
        @foreach($artikel as $a)
        <div class="col-md-12 mb-4">
            <div class="card shadow-sm border-0 p-3">
                <div class="card-body">
                    <h2 class="card-title fw-semibold text-primary mb-2">{{ $a['judul'] }}</h2>
                    <p class="text-muted small">📅 Dipublikasikan pada: {{ $a['tanggal'] }}</p>
                    <p class="card-text text-secondary mt-3">{{ $a['ringkasan'] }}</p>
                    <a href="#" class="btn btn-sm btn-primary">Baca Artikel</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
