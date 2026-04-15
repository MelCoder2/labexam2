{{-- resources/views/orders/index.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Orders</h2>
    <a href="{{ route('orders.create') }}" class="btn btn-primary">+ New Order</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Payment</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td>₱{{ number_format($order->total_amount, 2) }}</td>
                    <td>{{ ucfirst($order->status) }}</td>
                    <td>
                        @if($order->payment)
                            <span class="badge bg-success">Paid</span>
                        @else
                            <span class="badge bg-danger">Unpaid</span>
                        @endif
                    </td>
                    <td>{{ $order->created_at->format('Y-m-d') }}</td>
                    <td>
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-info btn-sm">View</a>
                        @if(!$order->payment)
                            <a href="{{ route('payments.create', $order) }}" class="btn btn-success btn-sm">Pay</a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center">No orders</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection