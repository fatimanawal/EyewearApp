@extends('layouts/contentNavbarLayout')

@section('title', 'Brand - Create')

@section('content')
<form method="POST" action="{{ route('brands.store') }}"  enctype="multipart/form-data">
  @csrf
  @include('brands._form')
</form>
@endsection
