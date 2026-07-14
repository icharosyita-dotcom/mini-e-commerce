<?php
namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = Cart::with('items.produk','items.color')
                    ->where('user_id', Auth::id())->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect('/cart')->with('error', 'Keranjang masih kosong!');
        }

        return view('checkout.index', compact('cart'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_penerima'     => 'required|string|max:255',
            'phone'             => 'required|string|max:20',
            'alamat'            => 'required|string',
            'kecamatan'         => 'required|string',
            'kota'              => 'required|string',
            'provinsi'          => 'required|string',
            'kode_pos'          => 'required|string|max:10',
            'catatan'           => 'nullable|string',
            'metode_pembayaran' => 'required|in:qris,va_bca,va_bri,va_bni',
        ]);

        $cart = Cart::with('items.produk','items.color')
                    ->where('user_id', Auth::id())->firstOrFail();

        if ($cart->items->isEmpty()) {
            return redirect('/cart')->with('error', 'Keranjang kosong!');
        }

        // Cek stok
        foreach ($cart->items as $item) {
            if ($item->color->stok < $item->qty) {
                return back()->with('error', 'Stok '.$item->produk->nama.' warna '.$item->color->nama_warna.' tidak cukup!');
            }
        }

        DB::transaction(function () use ($request, $cart) {
            $total = $cart->items->sum(fn($i) => $i->produk->harga * $i->qty);

            $order = Order::create([
                'user_id'           => Auth::id(),
                'kode_order'        => 'ORD-'.strtoupper(Str::random(8)),
                'nama_penerima'     => $request->nama_penerima,
                'phone'             => $request->phone,
                'alamat'            => $request->alamat,
                'kecamatan'         => $request->kecamatan,
                'kota'              => $request->kota,
                'provinsi'          => $request->provinsi,
                'kode_pos'          => $request->kode_pos,
                'catatan'           => $request->catatan,
                'total'             => $total,
                'metode_pembayaran' => $request->metode_pembayaran,
                'status'            => 'menunggu_pembayaran',
            ]);

            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id'         => $order->id,
                    'produk_id'        => $item->produk_id,
                    'product_color_id' => $item->product_color_id,
                    'nama_warna'       => $item->color->nama_warna,
                    'qty'              => $item->qty,
                    'subtotal'         => $item->produk->harga * $item->qty,
                ]);
                // Kurangi stok
                $item->color->decrement('stok', $item->qty);
            }

            // Buat nomor VA
            $noVa = $request->metode_pembayaran !== 'qris'
                ? '8808'.rand(100000000, 999999999)
                : null;

            Payment::create([
                'order_id' => $order->id,
                'metode'   => $request->metode_pembayaran,
                'nomor_va' => $noVa,
            ]);

            // Kosongkan keranjang
            $cart->items()->delete();

            session(['last_order_id' => $order->id]);
        });

        return redirect('/checkout/payment')->with('success', 'Order berhasil dibuat!');
    }

    public function payment()
    {
        $orderId = session('last_order_id');
        if (!$orderId) return redirect('/orders');

        $order = Order::with('orderItems.produk','orderItems.color','payment')
                      ->findOrFail($orderId);

        if ($order->user_id !== Auth::id()) abort(403);

        return view('checkout.payment', compact('order'));
    }

    public function uploadBukti(Request $request)
    {
        $request->validate([
            'order_id'         => 'required|exists:orders,id',
            'bukti_pembayaran' => 'required|image|max:2048',
        ]);

        $order = Order::findOrFail($request->order_id);
        if ($order->user_id !== Auth::id()) abort(403);

        $path = $request->file('bukti_pembayaran')->store('bukti', 'public');

        $order->payment()->update(['bukti_pembayaran' => $path]);
        $order->update(['status' => 'menunggu_verifikasi']);

        return redirect('/orders/'.$order->id)->with('success', 'Bukti pembayaran berhasil diupload!');
    }
}
