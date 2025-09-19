@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Restock Product: {{ $product->name }}</h2>

    @if(session('success'))
        <div class="alert alert-success mt-2">
            {{ session('success') }}
        </div>
    @endif

    <div class="card mt-3">
        <div class="card-body">
            <p>Current Stock: <strong>{{ $product->stock }}</strong></p>

            <form method="POST" action="{{ route('admin.products.restock', $product->id) }}">
                @csrf

                <div class="mb-3">
                    <label for="quantity" class="form-label">Add Quantity</label>
                    <input type="number" class="form-control" name="quantity" id="quantity" required min="1">
                    @error('quantity')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="note" class="form-label">Note (optional)</label>
                    <input type="text" class="form-control" name="note" id="note">
                </div>

                <button type="submit" class="btn btn-success">Update Stock</button>
                <a href="{{ route('admin.products.stock.index') }}" class="btn btn-secondary">Back to Stock List</a>
            </form>
        </div>
    </div>
</div>
@endsection
