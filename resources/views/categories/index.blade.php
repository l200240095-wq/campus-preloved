
@extends('layouts.admin')

@section('title', 'Manajemen Kategori - Campus Preloved')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/kategori.css') }}">
@endpush

@section('content')
<div class="category-page">
    <div class="container">

        <div class="category-header">
            <div>
                <h1>Manajemen Kategori</h1>
                <p>Kelola kategori produk Campus Preloved.</p>
            </div>

            <a href="{{ route('admin.kategori.create') }}"
               class="btn-add-category">
                + Tambah Kategori
            </a>
        </div>

        @if (session('success'))
            <div class="category-alert success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="category-alert error">
                {{ session('error') }}
            </div>
        @endif

        <div class="category-table-wrapper">
            <table class="category-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kategori</th>
                        <th>Jumlah Produk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $category->nama_kategori }}
                            </td>

                            <td>
                                {{ $category->products_count }} Produk
                            </td>

                            <td>
                                <div class="category-actions">

                                    <a href="{{ route('admin.kategori.edit', $category->id) }}"
                                       class="btn-edit-category">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.kategori.destroy', $category->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus kategori ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn-delete-category">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="category-empty">
                                Belum ada kategori yang tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
