@extends('layouts.admin')
@section('content')
<h2>Product Stock List</h2>
<table class="table table-bordered">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Stock</th>
    <th>Actions</th>
</tr>
@foreach($products as $product)
<tr>
    <td>{{ $product->id }}</td>
    <td>{{ $product->name }}</td>
    <td>{{ $product->stock }}</td>
    <td>
        <a href="{{ route('admin.products.restock.form',$product->id) }}" class="btn btn-success btn-sm">Restock</a>
        <a href="{{ route('admin.products.adjust.form',$product->id) }}" class="btn btn-warning btn-sm">Adjust</a>
        <a href="{{ route('admin.products.history',$product->id) }}" class="btn btn-info btn-sm">History</a>
    </td>
</tr>
@endforeach
</table>
{{ $products->links() }}
@endsection
