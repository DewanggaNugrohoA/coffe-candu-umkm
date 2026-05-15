<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Gallery;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Product::count();

        $totalGaleri = Gallery::count();

        return view('admin.dashboard', compact(
            'totalProduk',
            'totalGaleri'
        ));
    }
}