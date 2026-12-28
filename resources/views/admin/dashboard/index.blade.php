@extends('layouts.admin')
@section('title', 'Dashboard Admin - Campus Preloved')

@section('content')
    <h1>Dashboard Admin</h1>

    <div class="menu-grid">
        @foreach ($ringkasan as $label => $jumlah)
            <div class="menu-card">{{ $label }}<strong>{{ $jumlah }}</strong></div>
        @endforeach
    </div>

    <div class="table-container">
        <h2>Produk Terbaru</h2>
        <table class="admin-table">
            <thead><tr><th>Produk</th><th>Penjual</th><th>Status</th></tr></thead>
            <tbody>
                @forelse ($terbaru as $product)
                    <tr>
                        <td>{{ $product->nama_produk }}</td>
                        <td>{{ $product->user->name ?? '-' }}</td>
                        <td>{{ ucfirst($product->status) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="empty-message">Belum ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection