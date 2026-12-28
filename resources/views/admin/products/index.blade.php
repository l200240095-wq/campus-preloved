@extends('layouts.admin')
@section('title', 'Kelola Produk - Campus Preloved')

@section('content')
    <div class="page-heading">
        <h1>Manajemen Produk</h1>
        <form method="GET" class="alat">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari lalu tekan Enter">
        </form>
    </div>

    @if (session('success')) <div class="alert-success">{{ session('success') }}</div> @endif

    <div class="table-container">
        <table class="admin-table">
            <thead><tr><th>Produk</th><th>Kategori</th><th>Penjual</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td><a href="{{ route('produk.show', $product) }}">{{ $product->nama_produk }}</a></td>
                        <td>{{ $product->category->nama_kategori ?? '-' }}</td>
                        <td>{{ $product->user->name ?? '-' }}</td>
                        <td>{{ ucfirst($product->status) }}</td>
                        <td class="action-buttons">
                            <form action="{{ route('admin.produk.status', $product) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="{{ $product->status === 'tersedia' ? 'terjual' : 'tersedia' }}">
                                <button type="submit">Tandai {{ $product->status === 'tersedia' ? 'Terjual' : 'Tersedia' }}</button>
                            </form>
                            <form action="{{ route('admin.produk.destroy', $product) }}" method="POST"
                                  onsubmit="return confirm('Hapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-button">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty-message">Belum ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $products->links('components.pagination') }}
@endsection