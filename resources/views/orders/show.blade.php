{{-- resources/views/orders/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Order Details')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0"><i class="fas fa-receipt"></i> Order Details</h4>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <strong>Order Number:</strong><br>
                        <h3>{{ $order->order_number }}</h3>
                    </div>
                    <div class="col-md-6 text-end">
                        <strong>Date:</strong><br>
                        {{ $order->created_at->format('F d, Y h:i A') }}
                    </div>
                </div>
                
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Rice Product</th>
                            <th>Quantity (kg)</th>
                            <th>Price per kg</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->orderItems as $item)
                        <tr>
                            <td><strong>{{ $item->riceProduct->name }}</strong></td>
                            <td>{{ number_format($item->quantity_kg, 2) }}</td>
                            <td>₱{{ number_format($item->price_per_kg, 2) }}</td>
                            <td>₱{{ number_format($item->subtotal, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-dark">
                        <tr>
                            <th colspan="3" class="text-end">Total Amount:</th>
                            <th>₱{{ number_format($order->total_amount, 2) }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header {{ $order->payment ? 'bg-success' : 'bg-danger' }} text-white">
                <h5 class="mb-0">
                    <i class="fas fa-credit-card"></i> 
                    Payment Status: {{ $order->payment ? 'Paid' : 'Unpaid' }}
                </h5>
            </div>
            <div class="card-body">
                @if($order->payment)
                    <div class="mb-3">
                        <strong>Amount Paid:</strong><br>
                        <h4 class="text-success">₱{{ number_format($order->payment->amount_paid, 2) }}</h4>
                    </div>
                    <div class="mb-3">
                        <strong>Change:</strong><br>
                        <h4>₱{{ number_format($order->payment->change_given, 2) }}</h4>
                    </div>
                    <div class="mb-3">
                        <strong>Payment Method:</strong><br>
                        {{ ucfirst($order->payment->payment_method) }}
                    </div>
                    <div class="mb-3">
                        <strong>Paid At:</strong><br>
                        {{ $order->payment->paid_at->format('F d, Y h:i A') }}
                    </div>
                    @if($order->payment->remarks)
                    <div class="mb-3">
                        <strong>Remarks:</strong><br>
                        {{ $order->payment->remarks }}
                    </div>
                    @endif
                @else
                    <p class="text-center">This order has not been paid yet.</p>
                    <a href="{{ route('payments.create', $order) }}" class="btn btn-success w-100">
                        <i class="fas fa-credit-card"></i> Process Payment Now
                    </a>
                @endif
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0"><i class="fas fa-user"></i> Customer Info</h5>
            </div>
            <div class="card-body">
                <strong>Name:</strong> {{ $order->user->name }}<br>
                <strong>Email:</strong> {{ $order->user->email }}
            </div>
        </div>
    </div>
</div>
@endsection