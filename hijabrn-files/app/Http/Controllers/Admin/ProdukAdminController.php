<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\ProductColor;
use Illuminate\Http\Request;

class ProdukAdminController extends Controller
{
    private array $warna_default = [
        ['Hitam','#222222'],['Broken White','#F5F0E8'],['Navy','#1B2A4A'],
        ['Biscuit','#D4B896'],['Ivory','#FFFFF0'],['Pink Powder','#F5C2C7'],
        ['Oat','#C8B99C'],['Soft Ivory','#FAF6ED'],['Mahogany','#4A1C1C'],
        ['Burgundy','#6D1A2A'],['Frappuccino','#C9A87C'],['Soft Blue','#B0C4DE'],
        ['Soft Grey','#D3D3D3'],['Soft Lilac','#E6D7F0'],['Sand','#C2B280'],['Khaky','#8B8556'],
    ];

    public function index()
    {
        $produk = Produk::with('colors')->latest()->get();
        return view('admin.produk.index', compact('produk'));
    }

    public function create()
    {
        return view('admin.produk.create', ['warna_default' => $this->warna_default]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'        => 'required|string|max:255',
            'harga'       => 'required|numeric|min:0',
            'deskripsi'   => 'nullable|string',
            'foto'        => 'nullable|image|max:2048',
            'stok_warna'  => 'required|array',
        ]);

        $foto = null;
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('produk', 'public');
        }

        $produk = Produk::create([
            'nama'      => $request->nama,
            'harga'     => $request->harga,
            'stok'      => array_sum($request->stok_warna),
            'deskripsi' => $request->deskripsi,
            'foto'      => $foto,
        ]);

        foreach ($this->warna_default as [$nama, $hex]) {
            $stok = (int)($request->stok_warna[$nama] ?? 0);
            if ($stok > 0) {
                ProductColor::create([
                    'produk_id'  => $produk->id,
                    'nama_warna' => $nama,
                    'kode_warna' => $hex,
                    'stok'       => $stok,
                ]);
            }
        }

        return redirect('/admin/produk')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit(Produk $produk)
    {
        $produk->load('colors');
        return view('admin.produk.edit', ['produk'=>$produk, 'warna_default'=>$this->warna_default]);
    }

    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'nama'       => 'required|string|max:255',
            'harga'      => 'required|numeric|min:0',
            'deskripsi'  => 'nullable|string',
            'foto'       => 'nullable|image|max:2048',
            'stok_warna' => 'required|array',
        ]);

        $foto = $produk->foto;
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('produk', 'public');
        }

        foreach ($this->warna_default as [$nama, $hex]) {
            $stok = (int)($request->stok_warna[$nama] ?? 0);
            ProductColor::updateOrCreate(
                ['produk_id'=>$produk->id, 'nama_warna'=>$nama],
                ['kode_warna'=>$hex, 'stok'=>$stok]
            );
        }

        $produk->update([
            'nama'      => $request->nama,
            'harga'     => $request->harga,
            'stok'      => array_sum($request->stok_warna),
            'deskripsi' => $request->deskripsi,
            'foto'      => $foto,
        ]);

        return redirect('/admin/produk')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Produk $produk)
    {
        $produk->delete();
        return redirect('/admin/produk')->with('success', 'Produk berhasil dihapus!');
    }
}
