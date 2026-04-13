<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        Product::create([
            'nama_produk' => $request->nama_produk,
            'harga'       => str_replace('.', '', $request->harga),
            'stok'        => $request->stok,
            'gambar'      => $this->uploadGambar($request)
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga'       => 'required|numeric|min:0',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $gambar = $this->uploadGambar($request, $product->gambar);

        $product->update([
            'nama_produk' => $request->nama_produk,
            'harga'       => str_replace('.', '', $request->harga),
            'gambar'      => $gambar ?? $product->gambar
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diupdate');
    }

    public function updateStok(Request $request, Product $product)
    {
        $request->validate(['stok' => 'required|integer|min:0']);
        $product->update(['stok' => $request->stok]);
        return redirect()->route('admin.products.index')->with('success', 'Stok berhasil diupdate');
    }

    public function destroy(Product $product)
    {
        if ($product->gambar) Storage::disk('public')->delete($product->gambar);
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus');
    }

    private function uploadGambar(Request $request, ?string $oldGambar = null): ?string
    {
        if (!$request->hasFile('gambar')) return null;
        if ($oldGambar) Storage::disk('public')->delete($oldGambar);
        return $request->file('gambar')->store('products', 'public');
    }
}