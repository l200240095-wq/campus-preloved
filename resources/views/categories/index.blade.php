@extends('layouts.admin')
@section('title', 'Kelola Kategori - Campus Preloved')

@section('content')
    <div class="page-heading">
        <h1>Manajemen Kategori</h1>
        <div class="alat">
            <input type="search" data-cari placeholder="Cari...">
            <a href="{{ route('admin.kategori.create') }}" class="add-button">+ Tambah Kategori</a>
        </div>
    </div>

    @if (session('success')) <div class="alert-success">{{ session('success') }}</div> @endif
    @if (session('error')) <div class="alert-error">{{ session('error') }}</div> @endif

    <div class="table-container">
        <table class="admin-table">
            <thead><tr><th>Kategori</th><th>Jumlah Produk</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $category->nama_kategori }}</td>
                        <td>{{ $category->products_count }}</td>
                        <td class="action-buttons">
                            <a href="{{ route('admin.kategori.edit', $category) }}" class="edit-button">Edit</a>
                            <form action="{{ route('admin.kategori.destroy', $category) }}" method="POST"
                                  onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-button">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="empty-message">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection