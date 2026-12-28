<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        // Mengambil seluruh kategori
        $categories = Category::withCount('products')->get();

        // Mengambil maksimal 8 produk terbaru yang masih tersedia
        $products = Product::with(['category', 'user'])
            ->where('status', 'tersedia')
            ->latest()
            ->take(8)
            ->get();

        return view('home', compact('categories', 'products'));
    }
}
