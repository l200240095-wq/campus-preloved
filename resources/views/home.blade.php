
@extends('layouts.app')

@section('title', 'Beranda - Campus Preloved')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
@endpush

@section('content')

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="container hero-container">

            <div class="hero-content">
                <span class="hero-label">
                    MARKETPLACE MAHASISWA
                </span>

                <h1>
                    Temukan Barang Favoritmu di
                    <span>Campus Preloved</span>
                </h1>

                <p>
                    Toko barang preloved khusus mahasiswa.
                    Temukan berbagai kebutuhan kuliah dengan
                    harga terjangkau dan kualitas terbaik.
                </p>

                <a href="#kategori" class="hero-button">
                    Jelajahi Produk
                </a>
            </div>

            <div class="hero-image">
                <div class="hero-image-placeholder">
                    <span>Campus Preloved</span>
                    <p>Belanja Hemat, Kuliah Bersahabat</p>
                </div>
            </div>

        </div>
    </section>

@endsection
