
@extends('layouts.mahasiswa')

@section('title', 'Produk Saya - Campus Preloved')

@section('content')
<div class="container">
    <h1>Produk Saya</h1>
    <p>Kelola produk preloved yang kamu jual.</p>

    <a href="{{ route('mahasiswa.produk.create') }}">
        + Tambah Produk
    </a>

    @if(session('success'))
        <div>
            {{ session('success') }}
        </div>
    @endif

    @if($products->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($products as $product)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            @if($product->foto)
                                <img
                                    src="{{ asset('storage/' . $product->foto) }}"
                                    alt="{{ $product->nama_produk }}"
                                    width="70"
                                >
                            @else
                                Tidak ada foto
                            @endif
                        </td>

                        <td>{{ $product->nama_produk }}</td>

                        <td>
                            Rp {{ number_format($product->harga, 0, ',', '.') }}
                        </td>

                        <td>
                            {{ $product->category->nama_kategori ?? '-' }}
                        </td>

                        <td>{{ ucfirst($product->status) }}</td>

                        <td>
                            <a href="{{ route('mahasiswa.produk.edit', $product->id) }}">
                                Edit
                            </a>

                            <form
                                action="{{ route('mahasiswa.produk.destroy', $product->id) }}"
                                method="POST"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    onclick="return confirm('Yakin ingin menghapus produk ini?')"
                                >
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $products->links() }}
    @else
        <p>Kamu belum memiliki produk.</p>
    @endif
</div>
@endsection
