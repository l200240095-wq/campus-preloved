<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->validate(['q' => 'nullable|string|max:100']);

        $products = Product::with(['user', 'category'])
            ->cari($filter)->latest()->paginate(10)->withQueryString();

        return view('admin.products.index', compact('products'));
    }

    public function status(Request $request, Product $product)
    {
        $product->update($request->validate(['status' => 'required|in:tersedia,terjual']));

        return back()->with('success', 'Status produk diperbarui.');
    }

    public function destroy(Product $product)
    {
        $foto = $product->foto;
        $product->delete();

        if ($foto) {
            Storage::disk('public')->delete($foto);
        }

        return back()->with('success', 'Produk berhasil dihapus.');
    }
}