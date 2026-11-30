<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::public()->latest()->get();

        return view('products.index', compact('products'));
    }

    public function show(Product $product)
    {
        abort_unless($product->isPublic(), 404);

        $related = Product::public()
            ->whereKeyNot($product->getKey())
            ->latest()
            ->take(3)
            ->get();

        return view('products.show', compact('product', 'related'));
    }
}
