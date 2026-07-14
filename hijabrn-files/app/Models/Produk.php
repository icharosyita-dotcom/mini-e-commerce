<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table    = 'produk';
    protected $fillable = ['nama','harga','stok','deskripsi','foto'];
    protected $casts    = ['harga'=>'decimal:2','stok'=>'integer'];
    protected $appends  = ['foto_url','harga_formatted'];

    public function colors()     { return $this->hasMany(ProductColor::class); }
    public function orderItems() { return $this->hasMany(OrderItem::class); }
    public function cartItems()  { return $this->hasMany(CartItem::class); }

    // Otomatis muncul di setiap JSON response
    public function getFotoUrlAttribute(): string
    {
        return $this->foto
            ? asset('storage/'.$this->foto)
            : 'https://placehold.co/400x300/f9e8ee/9B6B7A?text=HijabRN';
    }

    public function getHargaFormattedAttribute(): string
    {
        return 'Rp '.number_format($this->harga,0,',','.');
    }
}
