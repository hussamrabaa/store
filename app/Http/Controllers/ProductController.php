<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::public()->latest()->get();

        $stats = [
            'count' => $products->count(),
            'minPrice' => $products->min('price'),
            'maxPrice' => $products->max('price'),
            'averagePrice' => $products->avg('price'),
            'newest' => $products->first()?->created_at,
        ];

        return view('products.index', compact('products', 'stats'));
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
