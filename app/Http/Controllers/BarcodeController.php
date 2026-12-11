<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BarcodeController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('judul')->get(['id', 'judul', 'penulis', 'stok', 'barcode']);

        return view('admin.barcode', compact('products'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'barcode' => [
                'nullable', 'string', 'max:50', 'regex:/^[A-Za-z0-9\-\.]+$/',
                Rule::unique('products', 'barcode')->ignore($product->id),
            ],
        ], [
            'barcode.unique' => 'Barcode itu sudah dipakai buku lain.',
            'barcode.regex'  => 'Barcode hanya boleh huruf, angka, tanda minus dan titik.',
        ]);

        $product->update(['barcode' => $data['barcode'] ?? null]);

        return redirect()
            ->to(route('admin.barcode') . '#row-' . $product->id)
            ->with('success', 'Barcode "' . $product->judul . '" disimpan.');
    }
}