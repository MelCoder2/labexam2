{{-- resources/views/payments/show.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white text-center">
                <h3>OFFICIAL RECEIPT</h3>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <h5>Rice Shop System</h5>
                    <p>Receipt #: {{ $payment->id }}</p>
                </div>
                
                <table class="table table-bordered">
                    <tr>
                        <th>Order Number:</th>
                        <td>{{ $payment->order->order_number }}</td>
                    </tr>
                    <tr>
                        <th>Date Paid:</th>
                        <td>{{ $payment->paid_at->format('Y-m-d H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Total Amount:</th>
                        <td>₱{{ number_format($payment->order->total_amount, 2) }}</td>
                    </tr>
                    <tr class="table-success">
                        <th>Amount Paid:</th>
                        <td>₱{{ number_format($payment->amount_paid, 2) }}</td>
                    </tr>
                    <tr>
                        <th>Change:</th>
                        <td>₱{{ number_format($payment->change_given, 2) }}</td>
                    </tr>
                    <tr>
                        <th>Payment Method:</th>
                        <td>{{ ucfirst($payment->payment_method) }}</td>
                    </tr>
                    @if($payment->remarks)
                    <tr>
                        <th>Remarks:</th>
                        <td>{{ $payment->remarks }}</td>
                    </tr>
                    @endif
                </table>
                
                <div class="text-center mt-3">
                    <p><strong>Thank you for your purchase!</strong></p>
                    <button onclick="window.print()" class="btn btn-primary">Print Receipt</button>
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">Back to Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection