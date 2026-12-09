<?php

namespace App\Http\Controllers;

use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::public()->latest()->take(10)->get();
        $productCount = Product::public()->count();

        return view('home', compact('products', 'productCount'));
    }
}
