<section class="container" id="katalog">
    <div class="kategori-bar">
        <a href="{{ url()->current() }}#katalog" @class(['aktif' => !request('kategori')])><span>🛍️</span>Semua</a>

        @foreach ($categories as $category)
            @php
                $nama = strtolower($category->nama_kategori);
                $ikon = match (true) {
                    str_contains($nama, 'buku') => '📚',
                    str_contains($nama, 'tulis') => '✏️',
                    str_contains($nama, 'elektronik') => '💻',
                    str_contains($nama, 'praktikum') => '🧪',
                    str_contains($nama, 'kos') => '🛏️',
                    default => '📦',
                };
            @endphp
            <a href="{{ url()->current() }}?kategori={{ $category->id }}#katalog"
               @class(['aktif' => request('kategori') == $category->id])>
                <span>{{ $ikon }}</span>{{ $category->nama_kategori }}
            </a>
        @endforeach
    </div>

    <h2 class="judul">Produk Terbaru</h2>

    <div class="product-grid">
        @forelse ($products as $product)
            <article class="card">
                <a href="{{ route('produk.show', $product) }}" class="card-link" data-id="{{ $product->id }}">
                    <div class="foto">
                        @if ($product->foto)
                            <img src="{{ asset('storage/' . $product->foto) }}" alt="{{ $product->nama_produk }}" loading="lazy">
                        @else
                            <div class="no-photo">Belum ada foto</div>
                        @endif
                        <span class="label">{{ $product->kondisi ?? 'Preloved' }}</span>
                    </div>
                    <div class="card-body">
                        <small>{{ $product->category->nama_kategori ?? '-' }}</small>
                        <h3>{{ $product->nama_produk }}</h3>
                        <p class="price">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                        <small>📍 {{ $product->lokasi ?? '-' }}<br>👤 {{ $product->user->name ?? '-' }}</small>
                    </div>
                </a>

                @if (auth()->user()?->role === 'mahasiswa' && auth()->id() !== $product->user_id && $product->linkWhatsapp())
                    <a href="{{ $product->linkWhatsapp() }}" class="btn btn-wa" target="_blank" rel="noopener">Hubungi via WhatsApp</a>
                @endif
            </article>
        @empty
            <p class="empty">Belum ada barang yang cocok.</p>
        @endforelse
    </div>

    {{ $products->links('components.pagination') }}
</section>