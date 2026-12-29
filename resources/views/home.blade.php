@extends('layouts.app')

@section('title', 'Beranda - Campus Preloved')

@section('content')
    <section class="container sampul">
        <div class="sampul-isi">
            <h1>Barang kampus, harga <span>anak kos</span></h1>
            <p>Buku, alat praktikum, sampai perlengkapan kos dari sesama mahasiswa. Chat penjualnya, cek barangnya, bawa pulang.</p>
            <a href="#katalog" class="sampul-tombol isi">Cari barang</a>
            <a href="{{ auth()->check() ? url('/produk') : route('register') }}" class="sampul-tombol">Mulai jualan</a>
        </div>
        <img src="{{ asset('images/beranda.jpg') }}" alt="Kamera, buku, dan jaket preloved">
    </section>

    <section class="container langkah">
        <div><strong>1. Temukan</strong>Cari atau pilih kategori yang kamu butuhkan.</div>
        <div><strong>2. Chat</strong>Tanya dan nego langsung lewat WhatsApp.</div>
        <div><strong>3. Ketemuan</strong>Cek barang di sekitar kampus, baru bayar.</div>
    </section>

    @include('components.katalog')
@endsection