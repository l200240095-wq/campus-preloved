
@extends('layouts.mahasiswa')

@section('title', 'Tambah Produk - Campus Preloved')

@section('content')
<div class="container">

    <h1>Tambah Produk</h1>
    <p>Jual barang preloved kamu kepada mahasiswa lainnya.</p>

    <form action="{{ url('/mahasiswa/produk') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div style="margin-bottom: 15px;">
            <label>Nama Produk</label>
            <input type="text" name="nama_produk"
                value="{{ old('nama_produk') }}"
                placeholder="Masukkan nama produk"
                required>
            @error('nama_produk')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label>Kategori</label>
            <select name="category_id" required>
                <option value="">Pilih Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->nama_kategori }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label>Harga (Rp)</label>
            <input type="number" name="harga"
                value="{{ old('harga') }}"
                placeholder="Masukkan harga produk"
                min="0" required>
            @error('harga')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label>Deskripsi Produk</label>
            <textarea name="deskripsi"
                placeholder="Jelaskan kondisi dan detail produk">{{ old('deskripsi') }}</textarea>
            @error('deskripsi')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label>Lokasi</label>
            <input type="text" name="lokasi"
                value="{{ old('lokasi') }}"
                placeholder="Masukkan lokasi produk">
            @error('lokasi')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label>Kondisi Barang</label>
            <select name="kondisi">
                <option value="">Pilih Kondisi</option>
                <option value="Baru" {{ old('kondisi') == 'Baru' ? 'selected' : '' }}>Baru</option>
                <option value="Seperti Baru" {{ old('kondisi') == 'Seperti Baru' ? 'selected' : '' }}>Seperti Baru</option>
                <option value="Bekas" {{ old('kondisi') == 'Bekas' ? 'selected' : '' }}>Bekas</option>
            </select>
            @error('kondisi')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 20px;">
            <label>Foto Produk</label>
            <input type="file" name="foto" accept="image/*">
            @error('foto')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Simpan Produk</button>

        <a href="{{ url('/mahasiswa/produk') }}"
            style="margin-left: 10px;">
            Kembali
        </a>

    </form>
</div>
@endsection