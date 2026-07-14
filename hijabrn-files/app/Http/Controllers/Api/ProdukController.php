<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['success'=>true,'message'=>'Data produk berhasil diambil','data'=>Produk::all()]);
    }

    public function show(Produk $produk): JsonResponse
    {
        return response()->json(['success'=>true,'message'=>'Detail produk','data'=>$produk]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama'      => 'required|string|max:255',
            'harga'     => 'required|numeric|min:0',
            'stok'      => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('produk', 'public');
        }
        return response()->json(['success'=>true,'message'=>'Produk berhasil ditambahkan',
            'data'=>Produk::create($validated)], 201);
    }

    // Pakai POST + _method=PUT karena PHP tidak bisa baca multipart PUT
    public function update(Request $request, Produk $produk): JsonResponse
    {
        $validated = $request->validate([
            'nama'      => 'sometimes|string|max:255',
            'harga'     => 'sometimes|numeric|min:0',
            'stok'      => 'sometimes|integer|min:0',
            'deskripsi' => 'nullable|string',
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        if ($request->hasFile('foto')) {
            if ($produk->foto) Storage::disk('public')->delete($produk->foto);
            $validated['foto'] = $request->file('foto')->store('produk', 'public');
        }
        $produk->update($validated);
        return response()->json(['success'=>true,'message'=>'Produk berhasil diperbarui','data'=>$produk->fresh()]);
    }

    public function destroy(Produk $produk): JsonResponse
    {
        if ($produk->foto) Storage::disk('public')->delete($produk->foto);
        $produk->delete();
        return response()->json(['success'=>true,'message'=>'Produk berhasil dihapus','data'=>null]);
    }
}
