<footer class="footer" id="tentang">
    <div class="container footer-grid">
        <div>
            <h2>Barang lama, cerita baru.</h2>
            <p>Lemari lega, dompet aman, bumi senang. Preloved dari anak kampus, buat anak kampus.</p>
        </div>
        <div>
            <h3>Jelajahi</h3>
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('home') }}#katalog">Produk</a>
        </div>
        <div>
            <h3>Kategori</h3>
            @foreach (\App\Models\Category::orderBy('nama_kategori')->take(5)->get() as $item)
                <a href="{{ route('home', ['kategori' => $item->id]) }}#katalog">{{ $item->nama_kategori }}</a>
            @endforeach
        </div>
    </div>
    <p class="container copy">
        © 2026 Campus Preloved
        @guest · <a href="{{ route('admin.login') }}">Admin</a> @endguest
    </p>
</footer>