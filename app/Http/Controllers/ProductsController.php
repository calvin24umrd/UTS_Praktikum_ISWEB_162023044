<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductsController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    
    public function create()
    {
        return view('products.create');
    }

    
    public function store(Request $request)
    {
        // validasi
        $request->validate([
            'nama_produk' => 'required',
            'kode_produk' => 'required|unique:products,kode_produk',
            'stok' => 'required|integer',
            'harga' => 'required|numeric'
        ]);

        Product::create([
            'user_id' => auth()->id(),
            'nama_produk' => $request->nama_produk,
            'kode_produk' => $request->kode_produk,
            'stok' => $request->stok,
            'harga' => $request->harga,
        ]);

        return redirect('/products')->with('success', 'Produk berhasil ditambahkan');
    }

    
    public function show(string $id)
    {
        // optional (tidak wajib dipakai)
    }

    
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    
    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        
        $request->validate([
            'nama_produk' => 'required',
            'kode_produk' => 'required|unique:products,kode_produk,' . $id,
            'stok' => 'required|integer',
            'harga' => 'required|numeric'
        ]);

        $product->update([
            'nama_produk' => $request->nama_produk,
            'kode_produk' => $request->kode_produk,
            'stok' => $request->stok,
            'harga' => $request->harga,
        ]);

        return redirect('/products')->with('success', 'Produk berhasil diupdate');
    }

  
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect('/products')->with('success', 'Produk berhasil dihapus');
    }
}