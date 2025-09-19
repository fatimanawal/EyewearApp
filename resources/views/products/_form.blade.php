<div class="row">
  <div class="col-xl">
    <div class="card mb-3">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ isset($product) ? 'Edit Product' : 'Add Product' }}</h5> 
        <small class="text-body float-end">
          <a class="btn btn-primary" href="{{ route('products.index') }}">Back</a>
        </small>
      </div>
      <div class="card-body">
        <div class="row g-3">

          <div class="col-md-6">
            <label class="form-label">Name</label>
            <input type="text" class="form-control" name="name" value="{{ old('name', $product->name ?? '') }}">
          </div>

          <div class="col-md-6">
            <label class="form-label">SKU</label>
            <input type="text" class="form-control" name="sku" value="{{ old('sku', $product->sku ?? '') }}">
          </div>

          <div class="col-md-6">
            <label class="form-label">Category</label>
            <select class="form-select" name="category_id">
              <option value="">Select Category</option>
              <option value="1" {{ (old('category_id', $product->category_id ?? '') == 1) ? 'selected' : '' }}>One</option>
              <option value="2" {{ (old('category_id', $product->category_id ?? '') == 2) ? 'selected' : '' }}>Two</option>
              <option value="3" {{ (old('category_id', $product->category_id ?? '') == 3) ? 'selected' : '' }}>Three</option>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Brand</label>
            <select class="form-select" name="brand_id">
              <option value="">Select Brand</option>
              <option value="1" {{ (old('brand_id', $product->brand_id ?? '') == 1) ? 'selected' : '' }}>One</option>
              <option value="2" {{ (old('brand_id', $product->brand_id ?? '') == 2) ? 'selected' : '' }}>Two</option>
              <option value="3" {{ (old('brand_id', $product->brand_id ?? '') == 3) ? 'selected' : '' }}>Three</option>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Model Number</label>
            <input type="text" class="form-control" name="model_number" value="{{ old('model_number', $product->model_number ?? '') }}">
          </div>

          <div class="col-md-6">
            <label class="form-label">Frame Material</label>
            <select class="form-select" name="frame_material">
              <option value="">Select Frame Material</option>
              @foreach(['Metal','Plastic/Acetate','Combination','Titanium','Aluminum','Wood/Bamboo','TR90/Nylon'] as $material)
                <option value="{{ $material }}" {{ old('frame_material', $product->frame_material ?? '') == $material ? 'selected' : '' }}>{{ $material }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Lens Type</label>
            <select class="form-select" name="lens_type">
              <option value="">Select Lens Type</option>
              @foreach(['Single Vision','Bifocal','Progressive','Reading','Computer/Blue Light','Photochromic','Sunglasses','Polarized'] as $type)
                <option value="{{ $type }}" {{ old('lens_type', $product->lens_type ?? '') == $type ? 'selected' : '' }}>{{ $type }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Lens Material</label>
            <select class="form-select" name="lens_material">
              <option value="">Select Lens Material</option>
              @foreach(['Glass','Plastic / CR-39','Polycarbonate','Trivex','High-Index Plastic','Acrylic'] as $material)
                <option value="{{ $material }}" {{ old('lens_material', $product->lens_material ?? '') == $material ? 'selected' : '' }}>
                  {{ $material }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Frame Color</label>
            <select class="form-select" name="lens_color">
              <option value="">Select Lens Color</option>
              @foreach(['Gray','Brown','Amber','Green','Yellow','Blue','Violet','Gradient','Photochromic'] as $color)
                <option value="{{ $color }}" {{ old('lens_color', $product->lens_color ?? '') == $color ? 'selected' : '' }}>
                  {{ $color }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Lens Color</label>
            <select class="form-select" name="lens_color">
              <option value="">Select Lens Color</option>
              @foreach(['Gray','Brown','Amber','Green','Yellow','Blue','Violet','Gradient','Photochromic'] as $color)
                <option value="{{ $color }}" {{ old('lens_color', $product->lens_color ?? '') == $color ? 'selected' : '' }}>
                  {{ $color }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Frame Shape</label>
            <select class="form-select" name="frame_shape">
              <option value="">Select Shape</option>
              @foreach(['Round','Oval','Square','Rectangular','Cat-Eye','Aviator','Hexagonal','Wayfarer'] as $shape)
                <option value="{{ $shape }}" {{ old('frame_shape', $product->frame_shape ?? '') == $shape ? 'selected':'' }}>{{ $shape }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Size</label>
            <input type="text" class="form-control" name="size" value="{{ old('size', $product->size ?? '') }}">
          </div>

          <div class="col-md-6">
            <label class="form-label">Price</label>
            <input type="number" step="0.01" class="form-control" name="price" value="{{ old('price', $product->price ?? 0) }}">
          </div>

          <div class="col-md-6">
            <label class="form-label">Discount Price</label>
            <input type="number" step="0.01" class="form-control" name="discount_price" value="{{ old('discount_price', $product->discount_price ?? '') }}">
          </div>

          <div class="col-md-6">
            <label class="form-label">Stock</label>
            <input type="number" class="form-control" name="stock" value="{{ old('stock', $product->stock ?? 0) }}">
          </div>

          <div class="col-md-6">
            <label class="form-label">Gender</label>
            <select class="form-select" name="gender">
              <option value="">Select Gender</option>
              @foreach(['men','women','kids','unisex'] as $g)
                <option value="{{ $g }}" {{ (old('gender', $product->gender ?? '') == $g) ? 'selected':'' }}>{{ ucfirst($g) }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-md-2 d-flex align-items-center">
            <div class="form-check mt-4">
              <input class="form-check-input" type="checkbox" name="uv_protection" value="1" {{ old('uv_protection', $product->uv_protection ?? true) ? 'checked' : '' }}>
              <label class="form-check-label">UV Protection</label>
            </div>
          </div>

          <div class="col-md-2 d-flex align-items-center">
            <div class="form-check mt-4">
              <input class="form-check-input" type="checkbox" name="polarized" value="1" {{ old('polarized', $product->polarized ?? false) ? 'checked' : '' }}>
              <label class="form-check-label">Polarized</label>
            </div>
          </div>

          <div class="col-md-2">
            <label class="form-label">Weight (grams)</label>
            <input type="number" step="0.01" class="form-control" name="weight" value="{{ old('weight', $product->weight ?? '') }}">
          </div>

          <div class="col-md-6">
            <label class="form-label">Meta Title</label>
            <input type="text" class="form-control" name="meta_title" value="{{ old('meta_title', $product->meta_title ?? '') }}">
          </div>

          <div class="col-6">
            <label class="form-label">Description</label>
            <textarea class="form-control" rows="3" name="description">{{ old('description', $product->description ?? '') }}</textarea>
          </div>

          <div class="col-md-6">
            <label class="form-label">Meta Description</label>
            <textarea class="form-control" rows="3" name="meta_description">{{ old('meta_description', $product->meta_description ?? '') }}</textarea>
          </div>

          <div class="col-md-6 mb-6">
            <label for="formFileMultiple" class="form-label">Images</label>
            <input class="form-control" type="file" id="formFileMultiple" name="images[]" multiple>
          </div>

          <div class="col-12">
            <button type="submit" class="btn btn-primary">{{ isset($product) ? 'Update Product' : 'Add Product' }}</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
