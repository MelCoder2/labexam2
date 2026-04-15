{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5>Total Orders</h5>
                <h2>{{ $totalOrders ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5>Revenue</h5>
                <h2>₱{{ number_format($totalRevenue ?? 0, 2) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5>Products</h5>
                <h2>{{ $totalProducts ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5>Low Stock</h5>
                <h2>{{ $lowStockProducts ?? 0 }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Recent Orders</div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr><th>Order #</th><th>Total</th><th>Status</th><th>Date</th></tr>
                    </thead>
                    <tbody>
                        @forelse(($recentOrders ?? []) as $order)
                        <tr>
                            <td>{{ $order->order_number }}</td>
                            <td>₱{{ number_format($order->total_amount, 2) }}</td>
                            <td>{{ ucfirst($order->status) }}</td>
                            <td>{{ $order->created_at->format('Y-m-d') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center">No orders</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Recent Payments</div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr><th>Order #</th><th>Amount</th><th>Method</th><th>Date</th></tr>
                    </thead>
                    <tbody>
                        @forelse(($recentPayments ?? []) as $payment)
                        <tr>
                            <td>{{ $payment->order->order_number ?? 'N/A' }}</td>
                            <td>₱{{ number_format($payment->amount_paid, 2) }}</td>
                            <td>{{ ucfirst($payment->payment_method) }}</td>
                            <td>{{ $payment->paid_at->format('Y-m-d') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center">No payments</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection