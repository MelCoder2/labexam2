{{-- resources/views/payments/index.blade.php --}}
@extends('layouts.app')

@section('content')
<h2 class="mb-3">Payment History</h2>

<div class="card">
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Receipt #</th>
                    <th>Order #</th>
                    <th>Amount Paid</th>
                    <th>Change</th>
                    <th>Method</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                <tr>
                    <td>{{ $payment->id }}</td>
                    <td>{{ $payment->order->order_number }}</td>
                    <td>₱{{ number_format($payment->amount_paid, 2) }}</td>
                    <td>₱{{ number_format($payment->change_given, 2) }}</td>
                    <td>{{ ucfirst($payment->payment_method) }}</td>
                    <td>{{ $payment->paid_at->format('Y-m-d H:i') }}</td>
                    <td>
                        <a href="{{ route('payments.show', $payment) }}" class="btn btn-info btn-sm">Receipt</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center">No payments found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection