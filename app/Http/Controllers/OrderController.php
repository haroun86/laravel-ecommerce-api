<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function checkout(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $user = Auth::user();
        $items = $request->input('items');
        $totalAmount = 0;
        //! array keep data
        $orderProductsData = [];

        DB::beginTransaction();

        try {
            foreach ($items as $item) {
                //! lock for update
                $product = Product::lockForUpdate()->find($item['product_id']);
                //! check stock
                if (!$product || $product->stock_quantity < $item['quantity']) {
                    DB::rollBack();
                    return response()->json([
                        'message' => "{$product->name} is out of stock."
                    ], 422);
                }
                //! update stock
                $totalAmount += $product->price * $item['quantity'];
                //! add data to array
                $orderProductsData[$product->id] = [
                    'quantity' => $item['quantity'],
                    'price' => $product->price
                ];
                //! decrement stock quantity
                $product->decrement('stock_quantity', $item['quantity']);
            }

            $order = Order::create([
                'user_id' => $user->id,
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'shipping_address' => $request->shipping_address,
                'phone_number' => $request->phone_number,
            ]);
            //! attach products to order [pivot/ربط]
            $order->products()->attach($orderProductsData);
            //! commit transaction
            DB::commit();

            return response()->json([
                'message' => 'Your order has been placed successfully!',
                'order_id' => $order->id,
                'total_amount' => $totalAmount
            ], 201);

        } catch (\Exception $e) {
            //! rollback transaction
            DB::rollBack();
            //! return error
            return response()->json([
                'message' => 'An error occurred while processing your order. Please try again.',
                'error' => app()->environment() === 'testing' ? $e->getMessage() : null
            ], 500);
        }
    }
}