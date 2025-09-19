<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    public function index()
    {

        $products = Product::with(['category', 'images'])->get();

        $data = $products->map(function ($product) {
            return [
                'id'          => $product->id,
                'name'        => $product->name,
                'sku'         => $product->sku,
                'price'       => $product->price,
                'discount'    => $product->discount_price,
                'stock'       => $product->stock,
                'gender'      => $product->gender,
                'description' => $product->description,
                'category'    => $product->category->name ?? null,
                'images'      => $product->images->map(function($img) {
                    return [
                        'id' => $img->id,
                        'url' => $img->is_primary 
                            ? asset('storage/'.$img->path) 
                            : asset('storage/'.$img->path),
                        'is_primary' => $img->is_primary,
                    ];
                }),
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $data,
        ]);
    }

    public function show(Product $product)
    {
        $product->load(['category', 'images']);

        return response()->json([
            'status' => 'success',
            'data' => [
                'id'          => $product->id,
                'name'        => $product->name,
                'sku'         => $product->sku,
                'price'       => $product->price,
                'discount'    => $product->discount_price,
                'stock'       => $product->stock,
                'gender'      => $product->gender,
                'description' => $product->description,
                'category'    => $product->category->name ?? null,
                'images'      => $product->images->map(function($img) {
                    return [
                        'id' => $img->id,
                        'url' => asset('storage/'.$img->path),
                        'is_primary' => $img->is_primary,
                    ];
                }),
            ],
        ]);
    }
}
