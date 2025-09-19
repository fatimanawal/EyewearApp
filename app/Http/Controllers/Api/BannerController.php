<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::latest()->get();

        return response()->json([
            'status' => 'success',
            'banners' => $banners->map(function ($banner) {
                return [
                    'id' => $banner->id,
                    'name' => $banner->name,
                    'image' => $banner->image ? asset('storage/' . $banner->image) : null,
                ];
            })
        ]);
    }
}
