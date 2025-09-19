<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category','images')->paginate(15);
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'=>'required|string|max:255',
            //'category_id'=>'required|exists:categories,id',
            'category_id'=>'required',
            'sku'=>'nullable|string|unique:products,sku',
            'price'=>'required|numeric|min:0',
            'stock'=>'required|integer|min:0',
            'gender'=>'required|in:men,women,kids,unisex',
            'description'=>'nullable|string',
            'is_active'=>'sometimes|boolean',
            'images.*'=> 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data['is_active'] = $request->has('is_active');
        $product = Product::create($data);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                $product->images()->create([
                    'path' => $path,
                    'is_primary' => $index === 0,
                ]);
            }
        }

        return redirect()->route('products.index')->with('success','Product created');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        $product->load('images');
        return view('products.edit', compact('product','categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'=>'required|string|max:255',
            // 'category_id'=>'required|exists:categories,id',
            'category_id'=>'required',
            'sku'=>"nullable|string|unique:products,sku,{$product->id}",
            'price'=>'required|numeric|min:0',
            'stock'=>'required|integer|min:0',
            'gender'=>'required|in:men,women,kids,unisex',
            'description'=>'nullable|string',
            'is_active'=>'sometimes|boolean',
            'images.*'    => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $request->is_active = $request->has('is_active');
        $product->update($request->all());

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                $product->images()->create([
                    'path' => $path,
                    'is_primary' => false,
                ]);
            }
        }

        return redirect()->route('products.index')->with('success','Product updated');
    }

    public function show(Product $product)
    {
        $product->load('category','images');
        return view('products.show', compact('product'));
    }

    public function destroy(Product $product)
    {
        // delete images from disk
        foreach ($product->images as $img) {
            Storage::disk('public')->delete($img->path);
        }
        $product->delete();
        return redirect()->route('products.index')->with('success','Product deleted');
    }

    // simple route to delete a single image via id
    public function destroyImage(ProductImage $image)
    {
        Storage::disk('public')->delete($image->path);
        $image->delete();
        return back()->with('success','Image removed');
    }
}
