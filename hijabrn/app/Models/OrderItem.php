<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;
    protected $fillable = ['order_id','produk_id','product_color_id','nama_warna','qty','subtotal'];
    protected $casts    = ['qty'=>'integer','subtotal'=>'decimal:2'];

    public function order()  { return $this->belongsTo(Order::class); }
    public function produk() { return $this->belongsTo(Produk::class); }
    public function color()  { return $this->belongsTo(ProductColor::class,'product_color_id'); }
}
