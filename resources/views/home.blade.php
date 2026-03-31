@extends('layouts.app')

@section('title', 'Beranda - ' . $title)

@section('content')
    <!-- Hero Section -->
    <section class="hero-section text-center position-relative overflow-hidden">
        <div class="container position-relative z-1">
            <h1 class="display-4 fw-bold mb-3">{{ $title }}</h1>
            <p class="lead mb-4">{{ $subtitle }}</p>
            <a href="#katalog" class="btn btn-light btn-lg text-primary fw-semibold rounded-pill px-5 py-3 shadow">
                Mulai Membaca <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
        <!-- Decorative shapes for hero -->
        <div class="position-absolute top-0 start-0 w-100 h-100" style="opacity: 0.1; background: url('https://www.transparenttextures.com/patterns/cubes.png'); z-index: 0;"></div>
    </section>

    <!-- Statistics Section -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row g-4 justify-content-center">
                @foreach($stats as $stat)
                <div class="col-md-4 col-sm-6">
                    <div class="stat-card">
                        <h2 class="display-5 fw-bold text-primary mb-2">{{ $stat['count'] }}</h2>
                        <p class="text-muted text-uppercase mb-0 fw-semibold">{{ $stat['label'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="katalog" class="py-5 bg-light">
        <div class="container py-4">
            <div class="text-center mb-5">
                <span class="badge bg-primary-subtle text-primary mb-2 px-3 py-2 rounded-pill">Layanan Kami</span>
                <h2 class="fw-bold">Mengapa Memilih Layanan Kami?</h2>
                <p class="text-muted">Inovasi perpustakaan masa kini untuk kenyamanan Anda.</p>
            </div>
            
            <div class="row g-4">
                @foreach($features as $feature)
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm text-center p-4">
                        <div class="card-body">
                            <i class="bi {{ $feature['icon'] }} feature-icon d-inline-block"></i>
                            <h4 class="card-title fw-bold mt-3">{{ $feature['title'] }}</h4>
                            <p class="card-text text-muted">{{ $feature['desc'] }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section id="tentang" class="py-5 text-center bg-primary text-white">
        <div class="container py-4">
            <h2 class="fw-bold mb-3">Siap Untuk Meminjam Buku Pertamamu?</h2>
            <p class="lead mb-4 opacity-75">Daftar sekarang dan nikmati akses ke ribuan koleksi buku kami secara gratis.</p>
            <button class="btn btn-outline-light btn-lg rounded-pill px-5">Daftar Sekarang</button>
        </div>
    </section>
@endsection
