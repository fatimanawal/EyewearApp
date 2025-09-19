<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductImageController extends Controller
{

    public function store(Request $request, Product $product)
    {
        $request->validate([
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        foreach ($request->file('images') as $index => $image) {
            $path = $image->store('products', 'public');

            $product->images()->create([
                'path' => $path,
                'is_primary' => $index === 0 && $product->images()->count() === 0,
            ]);
        }

        return back()->with('success', 'Images uploaded successfully.');
    }

    public function update(Request $request, ProductImage $productImage)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($productImage->path && Storage::disk('public')->exists($productImage->path)) {
            Storage::disk('public')->delete($productImage->path);
        }

        $path = $request->file('image')->store('products', 'public');

        $productImage->update([
            'path' => $path,
        ]);

        return back()->with('success', 'Image updated successfully.');
    }

    public function destroy(ProductImage $productImage)
    {
        if ($productImage->path && Storage::disk('public')->exists($productImage->path)) {
            Storage::disk('public')->delete($productImage->path);
        }

        $productImage->delete();

        return back()->with('success', 'Image deleted successfully.');
    }

    public function makePrimary(ProductImage $productImage)
    {
        ProductImage::where('product_id', $productImage->product_id)
            ->update(['is_primary' => false]);

        $productImage->update(['is_primary' => true]);

        return back()->with('success', 'Primary image updated.');
    }
}
