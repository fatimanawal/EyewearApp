@extends('layouts/contentNavbarLayout')

@section('title', 'Orders')

@section('content')


<div class="card">
  <h5 class="card-header">Orders</h5>
  <div class="table-responsive text-nowrap">
    <table class="table table-striped">
      <thead>
        <tr>
            <th>#</th>
            <th>Product</th>
            <th>Lens</th>
            <th>Prescription</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
      </thead>
      <tbody class="table-border-bottom-0">
        @foreach($orders as $order)
        @foreach($order->items as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->product->name }}</td>
            <td>{{ $item->lens ? $item->lens->name : '-' }}</td>
            <td>
                @if($item->prescription_status == 'entered')
                    Right: SPH {{ $item->right_sph }}, CYL {{ $item->right_cyl }}, AX {{ $item->right_axis }}, ADD {{ $item->right_add }}<br>
                    Left: SPH {{ $item->left_sph }}, CYL {{ $item->left_cyl }}, AX {{ $item->left_axis }}, ADD {{ $item->left_add }}
                @elseif($item->prescription_status == 'uploaded')
                    <a href="{{ asset('storage/' . $item->power_file) }}" target="_blank">View Uploaded Prescription</a>
                @else
                    Submit Later
                @endif
            </td>
            <td>{{ $item->quantity }}</td>
            <td>{{ $item->price }}</td>
            <td>
                @if($item->order->status == 'pending')
                    <span class="badge bg-warning">Pending</span>
                @elseif($item->order->status == 'waiting_prescription')
                    <span class="badge bg-info">Waiting Prescription</span>
                @elseif($item->order->status == 'paid')
                    <span class="badge bg-success">Paid</span>
                @elseif($item->order->status == 'shipped')
                    <span class="badge bg-primary">Shipped</span>
                @elseif($item->order->status == 'completed')
                    <span class="badge bg-dark">Completed</span>
                @endif
            </td>
            <td>
                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-info">View</a>

                @if($item->prescription_status == 'later')
                    <a href="{{ route('orders.uploadPrescription', $item->id) }}" class="btn btn-sm btn-primary">Upload Prescription</a>
                @endif

                @if(in_array($order->status, ['pending','waiting_prescription']))
                    <form action="{{ route('orders.cancel', $order->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Cancel</button>
                    </form>
                @endif
            </td>
        </tr>
        @endforeach
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
