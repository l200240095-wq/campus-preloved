@extends('layouts.mahasiswa')
@section('title', 'Edit Produk - Campus Preloved')
@push('styles') <link rel="stylesheet" href="{{ asset('css/halaman.css') }}"> @endpush

@section('content')
<div class="container sempit">
    <h1>Edit Produk</h1>
    <form action="{{ route('mahasiswa.produk.update', $product) }}" method="POST" enctype="multipart/form-data" class="panel">
        @csrf
        @method('PUT')
        @include('mahasiswa.produk._form')
    </form>
</div>
<script src="{{ asset('js/halaman.js') }}" defer></script>
@endsection