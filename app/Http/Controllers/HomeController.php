<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->validate([
            'q' => 'nullable|string|max:100',
            'kategori' => 'nullable|integer',
        ]);

        $categories = Category::orderBy('nama_kategori')->get();

        $products = Product::with(['category', 'user'])
            ->where('status', 'tersedia')
            ->cari($filter)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('home', compact('categories', 'products'));
    }
}