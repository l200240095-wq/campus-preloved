@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')
<div class="container">
    <h2>Edit Kategori</h2>

    <form action="{{ route('admin.kategori.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="nama_kategori">Nama Kategori</label>
            <input
                type="text"
                name="nama_kategori"
                id="nama_kategori"
                value="{{ old('nama_kategori', $category->nama_kategori) }}"
                required
                class="form-control"
            >

            @error('nama_kategori')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan Perubahan
        </button>

        <a href="{{ route('admin.kategori.index') }}">
            Kembali
        </a>
    </form>
</div>
@endsection