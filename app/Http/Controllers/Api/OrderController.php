<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id'
        ]);

        $customer_id = $request->customer_id;
        $cartItems = Cart::where('customer_id', $customer_id)->get();

        if ($cartItems->isEmpty()) {
            return response()->json(['error' => 'Cart is empty'], 400);
        }

        $total = $cartItems->sum(function($item) {
            $lensPrice = $item->lens ? $item->lens->extra_price : 0;
            return ($item->product->price + $lensPrice) * $item->quantity;
        });

        DB::beginTransaction();

        try {
            $order = Order::create([
                'customer_id' => $customer_id,
                'total_amount' => $total,
                'status' => $cartItems->contains('prescription_status', 'later') ? 'waiting_prescription' : 'pending'
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'lens_id' => $item->lens_id,
                    'prescription_status' => $item->prescription_status,
                    'right_sph' => $item->right_sph,
                    'right_cyl' => $item->right_cyl,
                    'right_axis' => $item->right_axis,
                    'right_add' => $item->right_add,
                    'left_sph' => $item->left_sph,
                    'left_cyl' => $item->left_cyl,
                    'left_axis' => $item->left_axis,
                    'left_add' => $item->left_add,
                    'power_file' => $item->power_file,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price + ($item->lens ? $item->lens->extra_price : 0),
                ]);
            }

            Cart::where('customer_id', $customer_id)->delete();

            DB::commit();

            return response()->json(['success' => true, 'order_id' => $order->id]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['error' => 'Order could not be placed', 'message'=>$e->getMessage()], 500);
        }
    }

    public function index(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id'
        ]);

        $orders = Order::with('items.product','items.lens')
                       ->where('customer_id', $request->customer_id)
                       ->get();

        return response()->json($orders);
    }
}
