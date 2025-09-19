<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'product_id', 'lens_id',
        'prescription_status',
        'right_sph','right_cyl','right_axis','right_add',
        'left_sph','left_cyl','left_axis','left_add',
        'power_file','quantity','price'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function lens()
    {
        return $this->belongsTo(Lens::class);
    }
}
