<?php

namespace App\Http\Controllers;

use App\Models\Product;

class PetugasProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();
        return view('petugas.products.index', compact('products'));
    }
}