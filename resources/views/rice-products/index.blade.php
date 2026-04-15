{{-- resources/views/rice-products/index.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Rice Products</h2>
    <a href="{{ route('rice-products.create') }}" class="btn btn-primary">+ Add Product</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Price/Kg</th>
                    <th>Stock (kg)</th>
                    <th>Description</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riceProducts as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->name }}</td>
                    <td>₱{{ number_format($product->price_per_kg, 2) }}</td>
                    <td>{{ number_format($product->stock_quantity, 1) }}</td>
                    <td>{{ $product->description ?? '-' }}</td>
                    <td>
                        <a href="{{ route('rice-products.edit', $product) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('rice-products.destroy', $product) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center">No products found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection