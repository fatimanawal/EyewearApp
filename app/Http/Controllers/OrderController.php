<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('items.product', 'items.lens')->get();
        return view('orders.index', compact('orders'));
    }

    public function show($order_id)
    {
        $order = Order::with('items.product', 'items.lens')->findOrFail($order_id);
        return view('orders.show', compact('order'));
    }

    public function uploadPrescription(Request $request, $item_id)
    {
        $request->validate([
            'power_file' => 'required|file|mimes:jpg,png,pdf|max:2048'
        ]);

        $item = OrderItem::findOrFail($item_id);
        $item->power_file = $request->file('power_file')->store('powers','public');
        $item->prescription_status = 'uploaded';
        $item->save();

        // Update order status if all items have prescription
        $order = $item->order;
        if(!$order->items()->where('prescription_status','later')->exists()){
            $order->status = 'pending';
            $order->save();
        }

        return redirect()->back()->with('success','Prescription uploaded successfully.');
    }

    // Cancel order
    public function cancel($order_id)
    {
        $order = Order::findOrFail($order_id);
        if(!in_array($order->status,['pending','waiting_prescription'])){
            return redirect()->back()->with('error','Cannot cancel this order.');
        }

        $order->status = 'cancelled';
        $order->save();

        return redirect()->back()->with('success','Order cancelled successfully.');
    }

}
