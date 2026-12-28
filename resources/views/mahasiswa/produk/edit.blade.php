
@extends('layouts.mahasiswa')

@section('title', 'Edit Produk - Campus Preloved')

@section('content')
<div class="container">
    <h1>Edit Produk</h1>
    <p>Perbarui informasi produk preloved kamu.</p>

    @if($errors->any())
        <div>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('mahasiswa.produk.update', $product->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div>
            <label>Nama Produk</label>
            <input type="text" name="nama_produk"
                   value="{{ old('nama_produk', $product->nama_produk) }}"
                   required>
        </div>

        <div>
            <label>Kategori</label>
            <select name="category_id" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Harga (Rp)</label>
            <input type="number" name="harga"
                   value="{{ old('harga', $product->harga) }}"
                   min="0" required>
        </div>

        <div>
            <label>Deskripsi</label>
            <textarea name="deskripsi">{{ old('deskripsi', $product->deskripsi) }}</textarea>
        </div>

        <div>
            <label>Lokasi</label>
            <input type="text" name="lokasi"
                   value="{{ old('lokasi', $product->lokasi) }}">
        </div>

        <div>
            <label>Kondisi Barang</label>
            <select name="kondisi">
                <option value="Baru" {{ old('kondisi', $product->kondisi) == 'Baru' ? 'selected' : '' }}>Baru</option>
                <option value="Seperti Baru" {{ old('kondisi', $product->kondisi) == 'Seperti Baru' ? 'selected' : '' }}>Seperti Baru</option>
                <option value="Bekas" {{ old('kondisi', $product->kondisi) == 'Bekas' ? 'selected' : '' }}>Bekas</option>
            </select>
        </div>

        <div>
            <label>Foto Produk Saat Ini</label>

            @if($product->foto)
                <br>
                <img src="{{ asset('storage/' . $product->foto) }}"
                     alt="{{ $product->nama_produk }}"
                     width="120">
            @else
                <p>Belum ada foto produk.</p>
            @endif
        </div>

        <div>
            <label>Ganti Foto Produk</label>
            <input type="file" name="foto" accept="image/*">
            <small>Kosongkan jika tidak ingin mengganti foto.</small>
        </div>

        <button type="submit">Simpan Perubahan</button>

        <a href="{{ route('mahasiswa.produk-saya') }}">Kembali</a>
    </form>
</div>
@endsection
