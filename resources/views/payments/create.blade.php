{{-- resources/views/payments/create.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Order Summary</div>
            <div class="card-body">
                <h5>Order #: {{ $order->order_number ?? 'N/A' }}</h5>
                <table class="table table-bordered">
                    <thead>
                        <tr><th>Product</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr>
                    </thead>
                    <tbody>
                        @foreach($order->orderItems ?? [] as $item)
                        <tr>
                            <td>{{ $item->riceProduct->name ?? 'N/A' }}</td>
                            <td>{{ $item->quantity_kg ?? 0 }} kg</td>
                            <td>₱{{ number_format($item->price_per_kg ?? 0, 2) }}</td>
                            <td>₱{{ number_format($item->subtotal ?? 0, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3">Total Amount:</th>
                            <th>₱{{ number_format($order->total_amount ?? 0, 2) }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Process Payment</div>
            <div class="card-body">
                <form method="POST" action="{{ route('payments.store', $order ?? '') }}">
                    @csrf
                    <div class="mb-3">
                        <label>Amount Paid</label>
                        <input type="number" step="0.01" name="amount_paid" id="amountPaid" 
                               class="form-control" min="{{ $order->total_amount ?? 0 }}" required>
                    </div>
                    <div class="mb-3">
                        <label>Change</label>
                        <input type="text" id="change" class="form-control" readonly>
                    </div>
                    <div class="mb-3">
                        <label>Payment Method</label>
                        <select name="payment_method" class="form-control" required>
                            <option value="cash">Cash</option>
                            <option value="gcash">GCash</option>
                            <option value="bank_transfer">Bank Transfer</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Remarks</label>
                        <textarea name="remarks" class="form-control" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Pay Now</button>
                    <a href="{{ url('/orders') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('amountPaid').addEventListener('input', function() {
    const total = {{ $order->total_amount ?? 0 }};
    const paid = parseFloat(this.value) || 0;
    const change = paid - total;
    document.getElementById('change').value = change > 0 ? '₱' + change.toFixed(2) : '₱0.00';
});
</script>
@endsection