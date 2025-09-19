<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'sku',
        'price',
        'discount_price',
        'stock',
        'gender',
        'description',
        'brand_id',
        'model_number',
        'frame_material',
        'lens_type',
        'lens_material',
        'frame_color',
        'lens_color',
        'frame_shape',
        'size',
        'uv_protection',
        'polarized',
        'weight',
        'meta_title',
        'meta_description',
        'is_active'
    ];

    protected $casts = [
        'uv_protection' => 'boolean',
        'polarized' => 'boolean',
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'weight' => 'decimal:2',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function primaryImageUrl()
    {
        $img = $this->images()->where('is_primary', true)->first() ?? $this->images()->first();
        return $img ? asset('storage/'.$img->path) : asset('images/no-image.png');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }
}
