<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /** Daftar buku (dengan pencarian dan halaman). */
    public function index(Request $request)
    {
        $q = trim((string) $request->input('q', ''));

        $products = Product::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('judul', 'like', "%{$q}%")
                      ->orWhere('penulis', 'like', "%{$q}%")
                      ->orWhere('barcode', 'like', "%{$q}%");
                });
            })
            ->orderBy('judul')
            ->paginate(10)
            ->withQueryString();

        // Kategori yang sudah ada, untuk saran saat mengetik (supaya tidak salah eja)
        $kategori = Product::query()
            ->whereNotNull('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('admin.produk', compact('products', 'q', 'kategori'));
    }

    /** Tambah buku baru. */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), $this->aturan(), $this->pesan());

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('modal', 'tambah');   // supaya jendela tambah terbuka lagi
        }

        $data = $validator->validated();
        $data['barcode'] = $data['barcode'] ?? null;

        $produk = Product::create($data);

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Buku "' . $produk->judul . '" berhasil ditambahkan.');
    }

    /** Ubah data buku. */
    public function update(Request $request, Product $produk)
    {
        $validator = Validator::make($request->all(), $this->aturan($produk->id), $this->pesan());

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('modal', 'edit')
                ->with('edit_id', $produk->id);   // supaya jendela edit terbuka lagi
        }

        $data = $validator->validated();
        $data['barcode'] = $data['barcode'] ?? null;

        $produk->update($data);

        return redirect()
            ->back()
            ->with('success', 'Buku "' . $produk->judul . '" berhasil diperbarui.');
    }

    /** Hapus buku (diblokir kalau sudah pernah terjual). */
    public function destroy(Product $produk)
    {
        if ($produk->transactionDetails()->exists()) {
            return back()->with(
                'error',
                'Buku "' . $produk->judul . '" sudah pernah terjual, jadi tidak bisa dihapus '
                . '(riwayat transaksi dan laporan akan rusak). Kalau tidak dijual lagi, kosongkan stoknya lewat Edit.'
            );
        }

        try {
            $produk->delete();
        } catch (QueryException $e) {
            report($e);

            return back()->with('error', 'Buku tidak bisa dihapus karena masih terhubung dengan data lain.');
        }

        return back()->with('success', 'Buku "' . $produk->judul . '" berhasil dihapus.');
    }

    /** Aturan isian (dipakai tambah dan edit). */
    private function aturan(?int $abaikanId = null): array
    {
        return [
            'judul'    => ['required', 'string', 'max:150'],
            'penulis'  => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:50'],
            'harga'    => ['required', 'integer', 'min:0', 'max:100000000'],
            'stok'     => ['required', 'integer', 'min:0', 'max:100000'],
            'barcode'  => [
                'nullable', 'string', 'max:50', 'regex:/^[A-Za-z0-9\-\.]+$/',
                Rule::unique('products', 'barcode')->ignore($abaikanId),
            ],
        ];
    }

    private function pesan(): array
    {
        return [
            'judul.required'    => 'Judul wajib diisi.',
            'penulis.required'  => 'Penulis wajib diisi.',
            'kategori.required' => 'Kategori wajib diisi.',
            'harga.required'    => 'Harga wajib diisi.',
            'harga.integer'     => 'Harga harus berupa angka bulat (tanpa titik atau koma).',
            'harga.min'         => 'Harga tidak boleh negatif.',
            'stok.required'     => 'Stok wajib diisi.',
            'stok.integer'      => 'Stok harus berupa angka bulat.',
            'stok.min'          => 'Stok tidak boleh negatif.',
            'barcode.unique'    => 'Barcode itu sudah dipakai buku lain.',
            'barcode.regex'     => 'Barcode hanya boleh huruf, angka, tanda minus dan titik.',
        ];
    }
}