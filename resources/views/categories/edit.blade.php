@extends('layouts/contentNavbarLayout')

@section('title', 'Category - Edit')

@section('content')
<form method="POST" action="{{ route('categories.update', $category->id) }}"  enctype="multipart/form-data">
  @csrf
  @method('PUT')
  @include('categories._form')
</form>
@endsection
