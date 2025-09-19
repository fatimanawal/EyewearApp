@extends('layouts/contentNavbarLayout')

@section('title', 'Banner - Edit')

@section('content')
<form method="POST" action="{{ route('banners.update', $banner->id) }}" enctype="multipart/form-data">
  @csrf
  @method('PUT')
  @include('banners._form')
</form>
@endsection
