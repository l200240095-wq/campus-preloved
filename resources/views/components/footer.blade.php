<footer class="footer" id="tentang">
    <div class="container footer-grid">
        <div>
            <img src="{{ asset('images/logo-putih.png') }}" alt="Campus Preloved" width="210">
            <p>Jual beli barang preloved antar mahasiswa. Hubungi penjual langsung lewat WhatsApp.</p>
        </div>
        <div>
            <h3>Navigasi</h3>
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('home') }}#katalog">Produk</a>
            <a href="#tentang">Tentang</a>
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