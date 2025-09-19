<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('brand')->nullable()->after('category_id');
            $table->string('model_number')->nullable()->after('brand');
            $table->string('frame_material')->nullable()->after('model_number');
            $table->string('lens_type')->nullable()->after('frame_material');
            $table->string('lens_material')->nullable()->after('lens_type');
            $table->string('frame_color')->nullable()->after('lens_material');
            $table->string('lens_color')->nullable()->after('frame_color');
            $table->string('frame_shape')->nullable()->after('lens_color');
            $table->string('size')->nullable()->after('frame_shape');
            $table->boolean('uv_protection')->default(true);
            $table->boolean('polarized')->default(false)->after('uv_protection');
            $table->decimal('weight', 5, 2)->nullable()->after('polarized');
            $table->decimal('discount_price', 10, 2)->nullable()->after('price');
            $table->string('meta_title')->nullable()->after('description');
            $table->string('meta_description')->nullable()->after('meta_title');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'brand', 'model_number', 'frame_material', 'lens_type', 'lens_material',
                'frame_color', 'lens_color', 'frame_shape', 'size',
                'uv_protection', 'polarized', 'weight',
                'discount_price', 'meta_title', 'meta_description'
            ]);
        });
    }
};
