
@extends('layouts.mahasiswa')

@section('title', 'Detail Produk - Campus Preloved')

@section('content')
<div class="container">
    <a href="{{ url('/mahasiswa/produk') }}">← Kembali ke Produk</a>

    <h1>Detail Produk</h1>

    <div>
        @if($product->foto)
            <img
                src="{{ asset('storage/' . $product->foto) }}"
                alt="{{ $product->nama_produk }}"
                width="300"
            >
        @else
            <p>Foto produk belum tersedia.</p>
        @endif
    </div>

    <div>
        <h2>{{ $product->nama_produk }}</h2>

        <h3>
            Rp {{ number_format($product->harga, 0, ',', '.') }}
        </h3>

        <p>
            <strong>Kategori:</strong>
            {{ $product->category->nama_kategori ?? '-' }}
        </p>

        <p>
            <strong>Kondisi:</strong>
            {{ $product->kondisi ?? '-' }}
        </p>

        <p>
            <strong>Lokasi:</strong>
            {{ $product->lokasi ?? '-' }}
        </p>

        <p>
            <strong>Status:</strong>
            {{ ucfirst($product->status) }}
        </p>

        <h3>Deskripsi Produk</h3>
        <p>{{ $product->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
    </div>

    <hr>

    <div>
        <h3>Informasi Penjual</h3>

        <p>
            <strong>Nama:</strong>
            {{ $product->user->name ?? '-' }}
        </p>

        @if($product->user && $product->user->no_whatsapp)
            @php
                $nomor = preg_replace('/[^0-9]/', '', $product->user->no_whatsapp);

                if (str_starts_with($nomor, '0')) {
                    $nomor = '62' . substr($nomor, 1);
                }
            @endphp

            <a href="https://wa.me/{{ $nomor }}" target="_blank">
                Hubungi Penjual melalui WhatsApp
            </a>
        @else
            <p>Nomor WhatsApp penjual belum tersedia.</p>
        @endif
    </div>
</div>
@endsection
