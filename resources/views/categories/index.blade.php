@extends('layouts/contentNavbarLayout')

@section('title', 'Tables - Basic Tables')

@section('content')

<div class="mb-6 text-end">
    <a class="btn btn-primary" href="{{ route('categories.create') }}">Create Category</a>
</div>

<div class="card">
  <h5 class="card-header">Categories</h5>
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
        @foreach($categories as $p)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $p->name }}</td>
          <td>
            <div class="dropdown">
              <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i class="bx bx-dots-vertical-rounded"></i></button>
              <div class="dropdown-menu">
                <a class="dropdown-item" href="{{ route('categories.edit', $p->id) }}">
                    <i class="bx bx-edit-alt me-1"></i> Edit
                </a>
                <form action="{{ route('categories.destroy', $p->id) }}" method="POST" class="d-inline delete-form">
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