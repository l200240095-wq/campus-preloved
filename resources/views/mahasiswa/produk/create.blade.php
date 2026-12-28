@extends('layouts.mahasiswa')
@section('title', 'Jual Barang - Campus Preloved')
@push('styles') <link rel="stylesheet" href="{{ asset('css/halaman.css') }}"> @endpush

@section('content')
<div class="container sempit">
    <h1>Jual Barang</h1>
    <form action="{{ route('mahasiswa.produk.store') }}" method="POST" enctype="multipart/form-data" class="panel">
        @csrf
        @include('mahasiswa.produk._form')
    </form>
</div>
<script src="{{ asset('js/halaman.js') }}" defer></script>
@endsection