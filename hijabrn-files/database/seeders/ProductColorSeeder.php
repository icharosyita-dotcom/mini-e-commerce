<?php
namespace Database\Seeders;

use App\Models\Produk;
use App\Models\ProductColor;
use Illuminate\Database\Seeder;

class ProductColorSeeder extends Seeder
{
    public function run(): void
    {
        $warna = [
            ['Hitam','#222222'],['Broken White','#F5F0E8'],['Navy','#1B2A4A'],
            ['Biscuit','#D4B896'],['Ivory','#FFFFF0'],['Pink Powder','#F5C2C7'],
            ['Oat','#C8B99C'],['Soft Ivory','#FAF6ED'],['Mahogany','#4A1C1C'],
            ['Burgundy','#6D1A2A'],['Frappuccino','#C9A87C'],['Soft Blue','#B0C4DE'],
            ['Soft Grey','#D3D3D3'],['Soft Lilac','#E6D7F0'],['Sand','#C2B280'],['Khaky','#8B8556'],
        ];

        Produk::all()->each(function (Produk $produk) use ($warna) {
            foreach ($warna as [$nama, $hex]) {
                if (!ProductColor::where('produk_id', $produk->id)->where('nama_warna', $nama)->exists()) {
                    ProductColor::create([
                        'produk_id'  => $produk->id,
                        'nama_warna' => $nama,
                        'kode_warna' => $hex,
                        'stok'       => rand(5, 25),
                    ]);
                }
            }
            $produk->stok = ProductColor::where('produk_id', $produk->id)->sum('stok');
            $produk->save();
        });
    }
}
