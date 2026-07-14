<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Produk;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_produk'  => Produk::count(),
            'total_order'   => Order::count(),
            'total_user'    => User::where('role','user')->count(),
            'total_stok'    => Produk::sum('stok'),
            'total_penjualan'=> Order::whereIn('status',['diproses','dikirim','selesai'])->sum('total'),
        ];

        $orders_baru = Order::with('user')->where('status','menunggu_verifikasi')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats','orders_baru'));
    }
}
