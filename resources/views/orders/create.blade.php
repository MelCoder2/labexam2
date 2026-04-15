{{-- resources/views/orders/create.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Create Order</div>
    <div class="card-body">
        <form method="POST" action="{{ route('orders.store') }}" id="orderForm">
            @csrf
            
            <div id="itemsContainer">
                <div class="row mb-3 item-row">
                    <div class="col-md-5">
                        <label>Rice Product</label>
                        <select name="items[0][rice_product_id]" class="form-control rice-select" required>
                            <option value="">Select Rice</option>
                            @foreach($riceProducts as $product)
                            <option value="{{ $product->id }}" data-price="{{ $product->price_per_kg }}">
                                {{ $product->name }} - ₱{{ number_format($product->price_per_kg, 2) }}/kg
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Quantity (kg)</label>
                        <input type="number" step="0.1" name="items[0][quantity_kg]" class="form-control quantity" required>
                    </div>
                    <div class="col-md-3">
                        <label>Subtotal</label>
                        <input type="text" class="form-control subtotal" readonly>
                    </div>
                    <div class="col-md-1">
                        <label>&nbsp;</label>
                        <button type="button" class="btn btn-danger remove-item" style="display:none;">Remove</button>
                    </div>
                </div>
            </div>
            
            <button type="button" id="addItem" class="btn btn-secondary mb-3">+ Add Item</button>
            
            <div class="row">
                <div class="col-md-4 offset-md-8">
                    <div class="card">
                        <div class="card-body">
                            <h5>Total: ₱ <span id="totalAmount">0.00</span></h5>
                        </div>
                    </div>
                </div>
            </div>
            
            <button type="submit" class="btn btn-success">Place Order</button>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<script>
let itemCount = 1;

document.getElementById('addItem').addEventListener('click', function() {
    const container = document.getElementById('itemsContainer');
    const newRow = container.children[0].cloneNode(true);
    newRow.innerHTML = newRow.innerHTML.replace(/\[0\]/g, `[${itemCount}]`);
    newRow.querySelectorAll('input, select').forEach(input => input.value = '');
    const removeBtn = newRow.querySelector('.remove-item');
    removeBtn.style.display = 'inline-block';
    container.appendChild(newRow);
    itemCount++;
    attachEvents();
});

function attachEvents() {
    document.querySelectorAll('.rice-select').forEach(select => {
        select.onchange = calculateTotal;
    });
    document.querySelectorAll('.quantity').forEach(input => {
        input.oninput = calculateTotal;
    });
    document.querySelectorAll('.remove-item').forEach(btn => {
        btn.onclick = function() {
            this.closest('.item-row').remove();
            calculateTotal();
        };
    });
}

function calculateTotal() {
    let total = 0;
    document.querySelectorAll('.item-row').forEach(row => {
        const select = row.querySelector('.rice-select');
        const quantity = row.querySelector('.quantity');
        const subtotalField = row.querySelector('.subtotal');
        
        if (select.value && quantity.value && quantity.value > 0) {
            const price = select.options[select.selectedIndex].dataset.price;
            const subtotal = price * quantity.value;
            subtotalField.value = '₱' + subtotal.toFixed(2);
            total += subtotal;
        } else {
            subtotalField.value = '';
        }
    });
    document.getElementById('totalAmount').innerText = total.toFixed(2);
}

attachEvents();
</script>
@endsection