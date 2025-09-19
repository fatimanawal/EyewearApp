@extends('layouts.app')

@section('content')
<h1>{{ $product->name }}</h1>
<p>Category: {{ $product->category->name }}</p>
<p>Price: ${{ $product->price }}</p>
<p>Stock: {{ $product->stock }}</p>
<p>Gender: {{ ucfirst($product->gender) }}</p>
<p>Description: {{ $product->description }}</p>

<h3>Images</h3>
@foreach($product->images as $img)
  <img src="{{ asset('storage/'.$img->path) }}" width="150" style="margin:5px;">
@endforeach

<a href="{{ route('products.index') }}">Back to list</a>
@endsection
