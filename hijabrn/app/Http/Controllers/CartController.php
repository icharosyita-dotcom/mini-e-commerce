<?php
namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ProductColor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = Cart::with('items.produk','items.color')
                    ->firstOrCreate(['user_id' => Auth::id()]);
        return view('cart.index', compact('cart'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'produk_id'        => 'required|exists:produk,id',
            'product_color_id' => 'required|exists:product_colors,id',
            'qty'              => 'required|integer|min:1',
        ]);

        $color = ProductColor::findOrFail($request->product_color_id);
        if ($color->stok < $request->qty) {
            return back()->with('error', 'Stok warna '.$color->nama_warna.' tidak cukup!');
        }

        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);

        $existing = CartItem::where('cart_id', $cart->id)
                            ->where('produk_id', $request->produk_id)
                            ->where('product_color_id', $request->product_color_id)
                            ->first();

        if ($existing) {
            $existing->increment('qty', $request->qty);
        } else {
            CartItem::create([
                'cart_id'          => $cart->id,
                'produk_id'        => $request->produk_id,
                'product_color_id' => $request->product_color_id,
                'qty'              => $request->qty,
            ]);
        }

        return redirect('/cart')->with('success', 'Produk ditambahkan ke keranjang!');
    }

    public function update(Request $request, CartItem $item)
    {
        $request->validate(['qty' => 'required|integer|min:1']);
        if ($item->cart->user_id !== Auth::id()) abort(403);

        if ($item->color->stok < $request->qty) {
            return back()->with('error', 'Stok tidak cukup!');
        }

        $item->update(['qty' => $request->qty]);
        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function remove(CartItem $item)
    {
        if ($item->cart->user_id !== Auth::id()) abort(403);
        $item->delete();
        return back()->with('success', 'Item dihapus dari keranjang.');
    }
}
