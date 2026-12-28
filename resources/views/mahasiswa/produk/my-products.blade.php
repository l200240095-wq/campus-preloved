@extends('layouts.mahasiswa')
@section('title', 'Produk Saya - Campus Preloved')
@push('styles') <link rel="stylesheet" href="{{ asset('css/halaman.css') }}"> @endpush

@section('content')
<div class="container">
    <div class="kepala">
        <h1>Produk Saya</h1>
        <a href="{{ route('mahasiswa.produk.create') }}" class="btn">+ Jual Barang</a>
    </div>

    @if ($products->isEmpty())
        <p class="empty">Kamu belum memiliki produk.</p>
    @else
        <table class="tabel-saya">
            <tr><th>Produk</th><th>Harga</th><th>Status</th><th>Aksi</th></tr>
            @foreach ($products as $product)
                <tr>
                    <td><a href="{{ route('produk.show', $product) }}">{{ $product->nama_produk }}</a></td>
                    <td>Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                    <td><span class="badge">{{ ucfirst($product->status) }}</span></td>
                    <td class="aksi">
                        <a href="{{ route('mahasiswa.produk.edit', $product) }}">Edit</a>

                        @if ($product->status === 'tersedia')
                            <form action="{{ route('mahasiswa.produk.terjual', $product) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit">Tandai Terjual</button>
                            </form>
                        @endif

                        <form action="{{ route('mahasiswa.produk.destroy', $product) }}" method="POST"
                              onsubmit="return confirm('Hapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    @endif

    {{ $products->links('components.pagination') }}
</div>
@endsection