@extends('layouts/contentNavbarLayout')

@section('title', 'Banners')

@section('content')

<div class="mb-6 text-end">
    <a class="btn btn-primary" href="{{ route('banners.create') }}">Create Banner</a>
</div>

<div class="card">
  <h5 class="card-header">Banners</h5>
  <div class="table-responsive text-nowrap">
    <table class="table table-striped">
      <thead>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody class="table-border-bottom-0">
        @foreach($banners as $p)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $p->name }}</td>
          <td>
            <div class="dropdown">
              <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i class="bx bx-dots-vertical-rounded"></i></button>
              <div class="dropdown-menu">
                <a class="dropdown-item" href="{{ route('banners.edit', $p->id) }}">
                    <i class="bx bx-edit-alt me-1"></i> Edit
                </a>
                <form action="{{ route('banners.destroy', $p->id) }}" method="POST" class="d-inline delete-form">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="dropdown-item">
                        <i class="bx bx-trash me-1"></i> Delete
                    </button>
                </form>
              </div>
            </div>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

@endsection