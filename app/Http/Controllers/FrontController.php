<?php

namespace App\Http\Controllers;

use App\Models\Admin\Product;

class FrontController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->take(3)->get();

        return view('home.index', compact('products'));
    }
}
