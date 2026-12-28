<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function mahasiswa(Request $request)
    {
        $filter = $request->validate([
            'q' => 'nullable|string|max:100',
            'kategori' => 'nullable|integer',
        ]);

        $categories = Category::orderBy('nama_kategori')->get();
        $products = Product::with(['category', 'user'])
            ->where('status', 'tersedia')
            ->cari($filter)->latest()->paginate(12)->withQueryString();
        $jumlahProdukSaya = $request->user()->products()->count();

        return view('mahasiswa.dashboard.index', compact('categories', 'products', 'jumlahProdukSaya'));
    }

    public function admin()
    {
        $ringkasan = [
            'Mahasiswa Terdaftar' => User::where('role', 'mahasiswa')->count(),
            'Total Produk' => Product::count(),
            'Kategori' => Category::count(),
            'Produk Tersedia' => Product::where('status', 'tersedia')->count(),
            'Produk Terjual' => Product::where('status', 'terjual')->count(),
        ];
        $terbaru = Product::with('user')->latest()->take(5)->get();

        return view('admin.dashboard.index', compact('ringkasan', 'terbaru'));
    }
}