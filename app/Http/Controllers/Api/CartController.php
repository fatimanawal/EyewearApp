<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Lens;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id'
        ]);

        $cart = Cart::with(['product', 'lens'])
                    ->where('customer_id', $request->customer_id)
                    ->get();

        return response()->json($cart);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'product_id' => 'required|exists:products,id',
            'lens_id' => 'nullable|exists:lenses,id',
            'prescription_status' => 'required|in:entered,uploaded,later',
            'right_sph' => 'nullable|string',
            'right_cyl' => 'nullable|string',
            'right_axis' => 'nullable|string',
            'right_add' => 'nullable|string',
            'left_sph' => 'nullable|string',
            'left_cyl' => 'nullable|string',
            'left_axis' => 'nullable|string',
            'left_add' => 'nullable|string',
            'power_file' => 'nullable|file|mimes:jpg,png,pdf|max:2048',
            'quantity' => 'nullable|integer|min:1',
        ]);

        if ($request->hasFile('power_file')) {
            $validated['power_file'] = $request->file('power_file')->store('powers', 'public');
        }

        $cart = Cart::create($validated);

        return response()->json(['success' => true, 'cart' => $cart]);
    }

    public function destroy(Request $request, $id)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id'
        ]);

        $cartItem = Cart::where('customer_id', $request->customer_id)->findOrFail($id);
        $cartItem->delete();

        return response()->json(['success' => true]);
    }
}
