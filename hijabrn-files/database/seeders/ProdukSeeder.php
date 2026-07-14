<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $produkData = [
            [
                'nama'      => 'Hijab Voal Ceruti Lux',
                'harga'     => 89000,
                'stok'      => 50,
                'deskripsi' => 'Bahan voal ceruti premium, anti-kusut, ringan dan breathable. Cocok untuk aktivitas harian maupun acara formal.',
            ],
            [
                'nama'      => 'Hijab Satin Silk Premium',
                'harga'     => 115000,
                'stok'      => 35,
                'deskripsi' => 'Tekstur satin mewah dengan kilap alami. Memberikan kesan elegan dan anggun untuk acara spesial.',
            ],
            [
                'nama'      => 'Hijab Jersey Spandex Fit',
                'harga'     => 75000,
                'stok'      => 60,
                'deskripsi' => 'Bahan jersey spandex fleksibel yang nyaman dipakai seharian. Ideal untuk aktivitas harian dan olahraga ringan.',
            ],
            [
                'nama'      => 'Hijab Paris Square',
                'harga'     => 65000,
                'stok'      => 40,
                'deskripsi' => 'Hijab segi empat bahan paris yang tipis dan adem. Mudah dibentuk sesuai selera.',
            ],
            [
                'nama'      => 'Hijab Rawis Wolvis',
                'harga'     => 95000,
                'stok'      => 30,
                'deskripsi' => 'Bahan wolvis berkualitas dengan tepi rawis yang cantik. Lembut di kulit dan tidak licin.',
            ],
            [
                'nama'      => 'Hijab Instant Bergo',
                'harga'     => 85000,
                'stok'      => 45,
                'deskripsi' => 'Hijab instan bergo yang praktis dipakai hanya dalam hitungan detik. Cocok untuk wanita aktif modern.',
            ],
        ];

        foreach ($produkData as $data) {
            Produk::firstOrCreate(['nama' => $data['nama']], $data);
        }
    }
}
