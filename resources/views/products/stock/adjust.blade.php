@extends('layouts.admin')
@section('content')
<h2>Adjust Stock for {{ $product->name }}</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('admin.products.adjust',$product->id) }}">
    @csrf
    <div class="mb-3">
        <label>Current Stock</label>
        <input type="number" class="form-control" value="{{ $product->stock }}" disabled>
    </div>
    <div class="mb-3">
        <label>New Stock</label>
        <input type="number" class="form-control" name="new_stock" value="{{ $product->stock }}" required>
        @error('new_stock') <span class="text-danger">{{ $message }}</span> @enderror
    </div>
    <div class="mb-3">
        <label>Note (optional)</label>
        <input type="text" class="form-control" name="note">
    </div>
    <button type="submit" class="btn btn-primary">Adjust Stock</button>
</form>
@endsection
