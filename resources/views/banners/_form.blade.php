<div class="row">
  <div class="col-xl">
    <div class="card mb-12">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ isset($banner) ? 'Edit Banner' : 'Add Banner' }}</h5> 
        <small class="text-body float-end">
          <a class="btn btn-primary" href="{{ route('banners.index') }}">Back</a>
        </small>
      </div>
      <div class="card-body">
        <div class="row g-3">

          <div class="col-md-6">
            <label class="form-label">Name</label>
            <input type="text" class="form-control" name="name" value="{{ old('name', $banner->name ?? '') }}">
          </div>

          <div class="col-md-6 mb-6">
            <label for="formFileMultiple" class="form-label">Image</label>
            <input class="form-control" type="file" id="formFileMultiple" name="image">

            @if(isset($banner) && $banner->image)
                <div class="mt-2">
                    <img src="{{ asset('storage/' . $banner->image) }}" style="max-width: 200px; height: auto;">
                </div>
            @endif
          </div>
          <div class="col-12">
            <button type="submit" class="btn btn-primary">{{ isset($banner) ? 'Update' : 'Add' }}</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
