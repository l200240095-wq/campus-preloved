@extends('layouts.mahasiswa')

@section('title', 'Daftar Produk - Campus Preloved')

@section('content')
    <div class="container">
        <a href="{{ route('mahasiswa.produk.create') }}" class="btn">+ Jual Barang</a>
    </div>

    @include('components.katalog')
@endsection