<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $fillable = ['cart_id','produk_id','product_color_id','qty'];
    protected $casts    = ['qty'=>'integer'];

    public function cart()  { return $this->belongsTo(Cart::class); }
    public function produk(){ return $this->belongsTo(Produk::class); }
    public function color() { return $this->belongsTo(ProductColor::class,'product_color_id'); }

    public function getSubtotalAttribute()
    {
        return $this->produk->harga * $this->qty;
    }
}
