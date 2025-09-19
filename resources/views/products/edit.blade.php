@extends('layouts/contentNavbarLayout')

@section('title', 'Product - Edit')

@section('content')
<form method="POST" action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data">
  @csrf
  @method('PUT')
  @include('products._form')
</form>

<div class="row">
  <div class="col-xl">
    <div class="card mb-12">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Product images</h5> 
      </div>
      <div class="card-body">
        <div class="row mb-3">
            @if(isset($product) && $product->images->count())
                @foreach($product->images as $image)
                    <div class="col-2 mb-3">
                        <div class="position-relative border rounded p-1">
                            @if($image->is_primary)
                                <span class="badge bg-primary position-absolute" style="top:5px; left:5px; z-index:10;">Primary</span>
                            @endif

                            <img src="{{ asset('storage/'.$image->path) }}" 
                                class="img-fluid rounded" 
                                style="display:block; max-height:150px; width:100%; object-fit:contain;">

                            <div class="d-flex justify-content-between mt-1">
                                <form action="{{ route('product-images.destroy', $image->id) }}" method="POST" class="d-inline delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger p-0 px-1">Delete</button>
                                </form>

                                @if(!$image->is_primary)
                                    <form action="{{ route('product-images.primary', $image->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success p-0 px-1">Primary</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <p class="text-muted">No images uploaded yet.</p>
            @endif
        </div>
      </div>
    </div>
  </div>
</div>

@endsection
