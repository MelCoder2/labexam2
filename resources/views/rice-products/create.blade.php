{{-- resources/views/rice-products/create.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Add Rice Product</div>
    <div class="card-body">
        <form method="POST" action="{{ route('rice-products.store') }}">
            @csrf
            <div class="mb-3">
                <label>Rice Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Price per Kilogram (₱)</label>
                <input type="number" step="0.01" name="price_per_kg" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Stock Quantity (kg)</label>
                <input type="number" step="0.1" name="stock_quantity" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="{{ route('rice-products.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection