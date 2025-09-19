@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Stock Movement History: {{ $product->name }}</h2>

    <a href="{{ route('admin.products.stock.index') }}" class="btn btn-secondary mb-3">Back to Stock List</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Type</th>
                <th>Quantity</th>
                <th>Order ID</th>
                <th>Note</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($movements as $movement)
                <tr>
                    <td>{{ $movement->id }}</td>
                    <td>{{ ucfirst($movement->type) }}</td>
                    <td>{{ $movement->quantity }}</td>
                    <td>{{ $movement->order_id ?? '-' }}</td>
                    <td>{{ $movement->note ?? '-' }}</td>
                    <td>{{ $movement->created_at->format('d-m-Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No stock movements found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Pagination -->
    <div class="d-flex justify-content-center">
        {{ $movements->links() }}
    </div>
</div>
@endsection
