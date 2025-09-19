<div class="row">
  <div class="col-xl">
    <div class="card mb-12">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ isset($category) ? 'Edit Category' : 'Add Category' }}</h5> 
        <small class="text-body float-end">
          <a class="btn btn-primary" href="{{ route('categories.index') }}">Back</a>
        </small>
      </div>
      <div class="card-body">
        <div class="row g-3">

          <div class="col-md-6">
            <label class="form-label">Name</label>
            <input type="text" class="form-control" name="name" value="{{ old('name', $category->name ?? '') }}">
          </div>

          <div class="col-md-6 mb-6">
            <label for="formFileMultiple" class="form-label">Image</label>
            <input class="form-control" type="file" id="formFileMultiple" name="image">

            @if(isset($category) && $category->image)
                <div class="mt-2">
                    <img src="{{ asset('storage/' . $category->image) }}" style="max-width: 200px; height: auto;">
                </div>
            @endif
          </div>

          <div class="col-12">
            <button type="submit" class="btn btn-primary">{{ isset($category) ? 'Update' : 'Add' }}</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
