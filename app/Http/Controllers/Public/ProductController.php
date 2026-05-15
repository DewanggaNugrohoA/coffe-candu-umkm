<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();

        return view('public.products.index', compact('products'));
    }

    public function detail($id)
    {
        $product = Product::findOrFail($id);

        return view('public.products.detail', compact('product'));
    }
}