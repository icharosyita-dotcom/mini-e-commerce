<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['order_id','metode','nomor_va','bukti_pembayaran'];

    public function order() { return $this->belongsTo(Order::class); }
}
