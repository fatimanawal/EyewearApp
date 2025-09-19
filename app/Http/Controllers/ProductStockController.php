<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class ProductStockController extends Controller
{
    public function index()
    {
        $products = Product::select('id','name','stock')->paginate(20);
        return view('products.stock.index', compact('products'));
    }

    public function showRestockForm($id)
    {
        $product = Product::findOrFail($id);
        return view('products.stock.restock', compact('product'));
    }

    public function restock(Request $request, $id)
    {
        $request->validate(['quantity'=>'required|integer|min:1','note'=>'nullable|string|max:255']);
        $product = Product::findOrFail($id);

        $product->increment('stock', $request->quantity);

        StockMovement::create([
            'product_id'=>$product->id,
            'quantity'=>$request->quantity,
            'type'=>'restock',
            'note'=>$request->note,
        ]);

        return redirect()->route('products.restock.form', $id)->with('success','Stock updated successfully!');
    }

    public function showAdjustForm($id)
    {
        $product = Product::findOrFail($id);
        return view('products.stock.adjust', compact('product'));
    }

    public function adjust(Request $request, $id)
    {
        $request->validate(['new_stock'=>'required|integer|min:0','note'=>'nullable|string|max:255']);
        $product = Product::findOrFail($id);
        $diff = $request->new_stock - $product->stock;
        $product->update(['stock'=>$request->new_stock]);

        StockMovement::create([
            'product_id'=>$product->id,
            'quantity'=>$diff,
            'type'=>'adjustment',
            'note'=>$request->note ?? 'Manual adjustment',
        ]);

        return redirect()->route('products.adjust.form',$id)->with('success','Stock adjusted successfully!');
    }

    public function history($id)
    {
        $product = Product::findOrFail($id);
        $movements = $product->stockMovements()->with('order')->orderBy('created_at','desc')->paginate(20);
        return view('products.stock.stock_history', compact('product','movements'));
    }
}
