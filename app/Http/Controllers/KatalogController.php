<?php

namespace App\Http\Controllers;

use App\Models\Product;

class KatalogController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('judul')
    ->get(['id', 'judul', 'penulis', 'harga', 'stok', 'kategori', 'barcode']);
        return view('user.katalog', compact('products'));
    }
}