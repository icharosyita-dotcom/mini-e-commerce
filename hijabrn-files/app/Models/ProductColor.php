<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductColor extends Model
{
    protected $fillable = ['produk_id','nama_warna','kode_warna','stok'];
    protected $casts    = ['stok'=>'integer'];

    public function produk()    { return $this->belongsTo(Produk::class); }
    public function cartItems() { return $this->hasMany(CartItem::class); }
}
