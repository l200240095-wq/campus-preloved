@php $item = $product ?? null; @endphp

@if ($errors->any())
    <ul class="alert">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<label for="nama_produk">Nama Produk</label>
<input id="nama_produk" name="nama_produk" value="{{ old('nama_produk', $item?->nama_produk) }}" required>

<label for="category_id">Kategori</label>
<select id="category_id" name="category_id" required>
    <option value="">Pilih kategori</option>
    @foreach ($categories as $category)
        <option value="{{ $category->id }}" @selected(old('category_id', $item?->category_id) == $category->id)>
            {{ $category->nama_kategori }}
        </option>
    @endforeach
</select>
@if ($categories->isEmpty())
    <p>Belum ada kategori. Minta admin menambahkannya.</p>
@endif

<label for="harga">Harga (Rp)</label>
<input type="number" id="harga" name="harga" min="0" step="any"
       value="{{ old('harga', $item ? (float) $item->harga : '') }}" required>

<label for="deskripsi">Deskripsi</label>
<textarea id="deskripsi" name="deskripsi" required>{{ old('deskripsi', $item?->deskripsi) }}</textarea>

<label for="lokasi">Lokasi</label>
<input id="lokasi" name="lokasi" value="{{ old('lokasi', $item?->lokasi) }}" required>

<label for="kondisi">Kondisi</label>
<select id="kondisi" name="kondisi" required>
    <option value="">Pilih kondisi</option>
    @foreach (\App\Models\Product::KONDISI as $kondisi)
        <option @selected(old('kondisi', $item?->kondisi) === $kondisi)>{{ $kondisi }}</option>
    @endforeach
</select>

@if ($item)
    <label for="status">Status</label>
    <select id="status" name="status">
        @foreach (['tersedia', 'terjual'] as $status)
            <option value="{{ $status }}" @selected(old('status', $item->status) === $status)>
                {{ ucfirst($status) }}
            </option>
        @endforeach
    </select>
@endif

<label for="foto">Foto (maksimal 2 MB)</label>
@if ($item?->foto)
    <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto saat ini" width="140">
@endif
<input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png,.webp">

<p><button type="submit">Simpan</button> <a href="{{ route('mahasiswa.produk-saya') }}">Kembali</a></p>