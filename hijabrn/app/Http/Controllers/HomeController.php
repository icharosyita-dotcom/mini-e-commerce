<?php
namespace App\Http\Controllers;

use App\Models\Produk;

class HomeController extends Controller
{
    public function index()
    {
        $produk = Produk::with('colors')->latest()->get();
        return view('welcome', compact('produk'));
    }
}
