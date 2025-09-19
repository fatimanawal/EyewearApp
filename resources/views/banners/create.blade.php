@extends('layouts/contentNavbarLayout')

@section('title', 'Banner - Create')

@section('content')
<form method="POST" action="{{ route('banners.store') }}" enctype="multipart/form-data">
  @csrf
  @include('banners._form')
</form>
@endsection
