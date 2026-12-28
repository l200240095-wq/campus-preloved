@extends('layouts.mahasiswa')

@section('title', 'Beranda Mahasiswa - Campus Preloved')

@section('content')
    <section class="container hero">
        <div>
            <h2>Halo, {{ auth()->user()->name }}! 👋</h2>
            <p>Kamu memiliki <strong>{{ $jumlahProdukSaya }}</strong> produk.</p>
            <a href="{{ route('mahasiswa.produk.create') }}" class="btn">+ Jual Barang</a>
            <a href="{{ route('mahasiswa.produk-saya') }}" class="btn btn-outline">Produk Saya</a>
        </div>
    </section>

    @include('components.katalog')
@endsection