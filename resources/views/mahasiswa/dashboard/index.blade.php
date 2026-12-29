@extends('layouts.mahasiswa')

@section('title', 'Beranda Mahasiswa - Campus Preloved')

@section('content')
    <section class="container banner">
        <div class="banner-isi">
            <h1>Halo, {{ auth()->user()->name }}!</h1>
            <p>Kamu memiliki <strong>{{ $jumlahProdukSaya }}</strong> produk.</p>
            <a href="{{ route('mahasiswa.produk.create') }}" class="banner-tombol isi">+ Jual Barang</a>
            <a href="{{ route('mahasiswa.produk-saya') }}" class="banner-tombol">Produk Saya</a>
        </div>
        <img src="{{ asset('images/banner-mahasiswa.png') }}" alt="">
    </section>

    @include('components.katalog')
@endsection