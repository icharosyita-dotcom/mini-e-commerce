<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Produk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // GET /api/orders
    public function index(Request $request): JsonResponse
    {
        $orders = Order::with('orderItems.produk')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar order',
            'data'    => $orders,
        ]);
    }

    // POST /api/orders
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'items'              => 'required|array|min:1',
            'items.*.produk_id'  => 'required|exists:produk,id',
            'items.*.qty'        => 'required|integer|min:1',
        ]);

        try {
            $order = DB::transaction(function () use ($validated, $request) {
                $total      = 0;
                $orderItems = [];

                foreach ($validated['items'] as $item) {
                    $produk = Produk::lockForUpdate()->find($item['produk_id']);

                    if ($produk->stok < $item['qty']) {
                        throw new \Exception("Stok {$produk->nama} tidak mencukupi (tersisa {$produk->stok})");
                    }

                    $subtotal     = $produk->harga * $item['qty'];
                    $total       += $subtotal;
                    $orderItems[] = [
                        'produk_id' => $produk->id,
                        'qty'       => $item['qty'],
                        'subtotal'  => $subtotal,
                    ];

                    $produk->decrement('stok', $item['qty']);
                }

                $order = Order::create([
                    'user_id' => $request->user()->id,
                    'total'   => $total,
                ]);

                $order->orderItems()->createMany($orderItems);

                return $order->load('orderItems.produk');
            });

            return response()->json([
                'success' => true,
                'message' => 'Order berhasil dibuat',
                'data'    => $order,
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
