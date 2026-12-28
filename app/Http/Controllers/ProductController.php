<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->validate([
            'q' => 'nullable|string|max:100',
            'kategori' => 'nullable|integer',
        ]);

        $categories = Category::orderBy('nama_kategori')->get();

        $products = Product::with(['user', 'category'])
            ->where('status', 'tersedia')
            ->cari($filter)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('mahasiswa.produk.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('nama_kategori')->get();

        return view('mahasiswa.produk.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('produk', 'public');
        }

        $data['user_id'] = Auth::id();
        $data['status'] = 'tersedia';

        Product::create($data);

        return redirect()->route('mahasiswa.produk-saya')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function myProducts()
    {
        $products = Product::with('category')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(12);

        return view('mahasiswa.produk.my-products', compact('products'));
    }

    public function show(Product $product)
    {
        $product->load(['user', 'category']);

        return view('mahasiswa.produk.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $this->pastikanPemilik($product);

        $categories = Category::orderBy('nama_kategori')->get();

        return view('mahasiswa.produk.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $this->pastikanPemilik($product);

        $data = $this->validasi($request);
        $fotoLama = $product->foto;

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('produk', 'public');
        }

        $product->update($data);

        // Foto lama dihapus setelah data baru tersimpan
        if (isset($data['foto']) && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()->route('mahasiswa.produk-saya')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $this->pastikanPemilik($product);

        $foto = $product->foto;
        $product->delete();

        if ($foto) {
            Storage::disk('public')->delete($foto);
        }

        return redirect()->route('mahasiswa.produk-saya')
            ->with('success', 'Produk berhasil dihapus.');
    }

    private function pastikanPemilik(Product $product): void
    {
        abort_unless($product->user_id === Auth::id(), 403);
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'category_id' => 'required|exists:categories,id',
            'nama_produk' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0|max:9999999999',
            'deskripsi' => 'required|string|max:5000',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'lokasi' => 'required|string|max:150',
            'kondisi' => ['required', Rule::in(Product::KONDISI)],
            'status' => 'sometimes|in:tersedia,terjual',
        ]);
    }
}