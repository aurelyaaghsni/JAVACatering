<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index() {
    // Ambil 3 menu teratas untuk halaman utama
    $products = \App\Models\Product::latest()->take(3)->get();
    return view('welcome', compact('products'));
}

public function allMenu() {
    // Ambil SEMUA menu untuk halaman katalog
    $products = \App\Models\Product::all();
    return view('menu', compact('products'));
}

public function show($id) {
    $product = \App\Models\Product::findOrFail($id);
    return view('detail', compact('product'));
}
}