@extends('layouts/contentNavbarLayout')

@section('title', 'Brand - Edit')

@section('content')
<form method="POST" action="{{ route('brands.update', $brand->id) }}"  enctype="multipart/form-data">
  @csrf
  @method('PUT')
  @include('brands._form')
</form>
@endsection
