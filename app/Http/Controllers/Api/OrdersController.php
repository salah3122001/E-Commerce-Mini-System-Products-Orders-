<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    //
    public function store(Request $request)
    {
        $request->validate([
            'address' => 'required|string',
            'phone'   => 'required|string',
            'items'   => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
        ]);

        $user = Auth::user();

        DB::beginTransaction();

        try {
            $total = 0;

            // 1) تحقق من المخزون واحسب التوتال
            foreach ($request->items as $item) {
                $product = Product::find($item['product_id']);

                if ($product->stock < $item['quantity']) {
                    return response()->json([
                        'message' => "Product '{$product->name}' is out of stock"
                    ], 400);
                }

                $total += $product->price * $item['quantity'];
            }

            // 2) إنشاء الأوردر
            $order = Order::create([
                'user_id' => $user->id,
                'address' => $request->address,
                'phone'   => $request->phone,
                'total'   => $total,
            ]);

            // 3) إنشاء order_items + خصم المخزون
            foreach ($request->items as $item) {

                $product = Product::find($item['product_id']);

                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $product->id,
                    'quantity'   => $item['quantity'],
                    'price'      => $product->price,
                    'subtotal'   => $product->price * $item['quantity'],
                ]);

                // خصم المخزون من المنتج
                $product->decrement('stock', $item['quantity']);
            }

            DB::commit();

            return response()->json([
                'message' => 'Order created successfully',
                'order_id' => $order->id,
                'total' => $order->total,
                'items' => $order->items
            ], 201);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'message' => 'Error while creating order',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}
