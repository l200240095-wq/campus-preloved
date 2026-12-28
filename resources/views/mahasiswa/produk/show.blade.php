@extends('layouts.mahasiswa')
@section('title', $product->nama_produk . ' - Campus Preloved')
@push('styles') <link rel="stylesheet" href="{{ asset('css/halaman.css') }}"> @endpush

@section('content')
<div class="container">
    <p><a href="{{ route('home') }}">Beranda</a> › Detail Produk</p>

    <div class="detail-3">
        <div class="bingkai">
            @if ($product->foto)
                <img src="{{ asset('storage/' . $product->foto) }}" alt="{{ $product->nama_produk }}">
            @else
                <div class="no-photo">Belum ada foto</div>
            @endif
        </div>

        <div class="panel">
            <h1>{{ $product->nama_produk }}</h1>
            <p class="price">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
            <span class="badge">{{ $product->kondisi ?? '-' }}</span>
            <span class="badge">{{ ucfirst($product->status) }}</span>
            <hr>
            <p>🏷️ {{ $product->category->nama_kategori ?? '-' }}<br>📍 {{ $product->lokasi ?? '-' }}</p>
            <h3>Deskripsi</h3>
            <p>{!! nl2br(e($product->deskripsi ?? 'Tidak ada deskripsi.')) !!}</p>
        </div>

        <aside>
            <div class="penjual">
                <h3>Penjual</h3>
                <span class="avatar">{{ mb_strtoupper(mb_substr($product->user->name ?? '?', 0, 1)) }}</span>
                <strong>{{ $product->user->name ?? '-' }}</strong>
            </div>

            @guest
                <a href="{{ route('login') }}" class="btn">Masuk untuk menghubungi</a>
            @else
                @if ($product->user_id === auth()->id())
                    <a href="{{ route('mahasiswa.produk.edit', $product) }}" class="btn">Edit Produk Saya</a>
                @elseif (auth()->user()->role === 'mahasiswa')
                    @if ($product->status !== 'tersedia')
                        <p>Barang ini sudah terjual.</p>
                    @elseif ($product->linkWhatsapp())
                        <a href="{{ $product->linkWhatsapp() }}" class="btn" target="_blank" rel="noopener">📞 Hubungi Penjual</a>
                    @else
                        <p>Penjual belum mengisi nomor WhatsApp.</p>
                    @endif
                @endif
            @endguest
        </aside>
    </div>
</div>
@endsection