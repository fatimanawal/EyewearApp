@extends('layouts/contentNavbarLayout')

@section('title', 'Category - Create')

@section('content')
<form method="POST" action="{{ route('categories.store') }}"  enctype="multipart/form-data">
  @csrf
  @include('categories._form')
</form>
@endsection
