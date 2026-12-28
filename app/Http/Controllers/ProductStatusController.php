<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductStatusController extends Controller
{
    public function __invoke(Request $request, Product $product)
    {
        abort_unless($product->user_id === $request->user()->id, 403);

        $product->update(['status' => 'terjual']);

        return back()->with('success', 'Produk ditandai terjual.');
    }
}