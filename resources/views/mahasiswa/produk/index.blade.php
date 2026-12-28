
@extends('layouts.mahasiswa')

@section('title', 'Daftar Produk - Campus Preloved')

@section('content')
<div class="container">

    <h1>Daftar Produk</h1>
    <p>Temukan barang preloved yang kamu butuhkan!</p>

    <div style="margin: 20px 0;">
        <a href="{{ route('mahasiswa.produk.create') }}">
            + Tambah Produk
        </a>
    </div>

    @if(session('success'))
        <div style="color: green; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

    @if($products->count() > 0)

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px;">

            @foreach($products as $product)

                <div style="border: 1px solid #ddd; padding: 15px; border-radius: 10px;">

                    @if($product->foto)
                        <img
                            src="{{ asset('storage/' . $product->foto) }}"
                            alt="{{ $product->nama_produk }}"
                            style="width: 100%; height: 180px; object-fit: cover;"
                        >
                    @endif

                    <h3>{{ $product->nama_produk }}</h3>

                    <p>
                        Rp {{ number_format($product->harga, 0, ',', '.') }}
                    </p>

                    <p>{{ $product->lokasi ?? 'Lokasi tidak tersedia' }}</p>

                    <p>Kondisi: {{ $product->kondisi ?? '-' }}</p>

                    <p>Kategori: {{ $product->category->nama_kategori ?? '-' }}</p>

                </div>

            @endforeach

        </div>

        <div style="margin-top: 20px;">
            {{ $products->links() }}
        </div>

    @else

        <p>Belum ada produk yang tersedia.</p>

    @endif

</div>
@endsection