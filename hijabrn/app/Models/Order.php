<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id','kode_order','nama_penerima','phone','alamat',
        'kecamatan','kota','provinsi','kode_pos','catatan',
        'total','metode_pembayaran','status',
    ];
    protected $casts = ['total'=>'decimal:2'];

    public function user()       { return $this->belongsTo(User::class); }
    public function orderItems() { return $this->hasMany(OrderItem::class); }
    public function payment()    { return $this->hasOne(Payment::class); }

    public function getTotalFormattedAttribute(): string
    {
        return 'Rp '.number_format($this->total, 0, ',', '.');
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'menunggu_pembayaran'  => 'Menunggu Pembayaran',
            'menunggu_verifikasi'  => 'Menunggu Verifikasi',
            'diproses'             => 'Diproses',
            'dikirim'              => 'Dikirim',
            'selesai'              => 'Selesai',
            'dibatalkan'           => 'Dibatalkan',
            default                => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'menunggu_pembayaran'  => '#F59E0B',
            'menunggu_verifikasi'  => '#3B82F6',
            'diproses'             => '#8B5CF6',
            'dikirim'              => '#06B6D4',
            'selesai'              => '#10B981',
            'dibatalkan'           => '#EF4444',
            default                => '#6B7280',
        };
    }
}
