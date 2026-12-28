<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Menampilkan semua produk
    public function index()
    {
        $products = Product::with(['user', 'category'])
            ->where('status', 'tersedia')
            ->latest()
            ->paginate(12);

        return view('mahasiswa.produk.index', compact('products'));
    }

    // Menampilkan form tambah produk
    public function create()
    {
        $categories = Category::all();

        return view('mahasiswa.produk.create', compact('categories'));
    }

    // Menyimpan produk baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'nama_produk' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'lokasi' => 'nullable|string|max:150',
            'kondisi' => 'nullable|string|max:50',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')
                ->store('produk', 'public');
        }

        $validated['user_id'] = Auth::id();
        $validated['status'] = 'tersedia';

        Product::create($validated);

        return redirect()
            ->route('mahasiswa.produk-saya')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    // Menampilkan produk milik mahasiswa
    public function myProducts()
    {
        $products = Product::with('category')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(12);

        return view('mahasiswa.produk.my-products', compact('products'));
    }

    // Menampilkan form edit produk
    public function edit(Product $product)
    {
        abort_unless($product->user_id === Auth::id(), 403);

        $categories = Category::all();

        return view('mahasiswa.produk.edit', compact('product', 'categories'));
    }

    // Memperbarui produk
    public function update(Request $request, Product $product)
    {
        abort_unless($product->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'nama_produk' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'lokasi' => 'nullable|string|max:150',
            'kondisi' => 'nullable|string|max:50',
        ]);

        if ($request->hasFile('foto')) {
            if ($product->foto) {
                Storage::disk('public')->delete($product->foto);
            }

            $validated['foto'] = $request->file('foto')
                ->store('produk', 'public');
        }

        $product->update($validated);

        return redirect()
            ->route('mahasiswa.produk-saya')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    
    // Menampilkan detail produk
    public function show(Product $product)
    {
        $product->load(['user', 'category']);

        return view('mahasiswa.produk.show', compact('product'));
    }

    
    // Menghapus produk
    public function destroy(Product $product)
    {
        abort_unless($product->user_id === Auth::id(), 403);

        if ($product->foto) {
            Storage::disk('public')->delete($product->foto);
        }

        $product->delete();

        return redirect()
            ->route('mahasiswa.produk-saya')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
