@extends('layouts/contentNavbarLayout')

@section('title', 'Product - Create')

@section('content')
<form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
  @csrf
  @include('products._form')
</form>
@endsection
