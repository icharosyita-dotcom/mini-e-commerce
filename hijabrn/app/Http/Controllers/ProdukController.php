<?php
namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::with('colors')->latest()->get();
        return view('produk.index', compact('produk'));
    }

    public function show(Produk $produk)
    {
        $produk->load('colors');
        return view('produk.show', compact('produk'));
    }

    // Methods berikut hanya dipakai via admin routes
    public function create()  { return view('produk.create'); }
    public function store(Request $request)  { return redirect('/produk'); }
    public function edit(Produk $produk)     { return view('produk.edit', compact('produk')); }
    public function update(Request $request, Produk $produk) { return redirect('/produk'); }
    public function destroy(Produk $produk)  { return redirect('/produk'); }
}
