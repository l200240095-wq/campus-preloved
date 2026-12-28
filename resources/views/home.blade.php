@extends('layouts.app')

@section('title', 'Beranda - Campus Preloved')

@section('content')
    <section class="container hero">
        <div>
            <h1>Campus <span>Preloved</span></h1>
            <h2>Toko Barang Preloved untuk Mahasiswa</h2>
            <p>Beli dan jual barang bekas yang masih layak pakai dengan harga terjangkau.
               Transaksi dilakukan langsung dengan penjual lewat WhatsApp.</p>
            <a href="#katalog" class="btn">Jelajahi Produk →</a>
        </div>
        <img src="{{ asset('images/masuk.png') }}" alt="Ilustrasi belanja">
    </section>

    @include('components.katalog')
@endsection