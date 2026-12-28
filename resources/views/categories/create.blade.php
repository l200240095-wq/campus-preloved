@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@section('content')
<div class="container">
    <h2>Tambah Kategori</h2>

    <form action="{{ route('admin.kategori.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="nama_kategori">Nama Kategori</label>
            <input
                type="text"
                name="nama_kategori"
                id="nama_kategori"
                value="{{ old('nama_kategori') }}"
                required
                class="form-control"
                placeholder="Masukkan nama kategori"
            >

            @error('nama_kategori')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan Kategori
        </button>

        <a href="{{ route('admin.kategori.index') }}">
            Kembali
        </a>
    </form>
</div>
@endsection