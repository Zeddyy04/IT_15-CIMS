@extends('layouts.app')

@section('title', $product->product_name . ' - Canteen Inventory')

@section('content')
<div class="mb-4">
    <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-sm mb-3">← Back to Products</a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h1 style="margin-top: 0;">{{ $product->product_name }}</h1>
        <div class="row">
            <div class="col-md-6">
                <p class="mb-2"><strong class="text-primary">Product Code:</strong> <span class="badge bg-secondary">{{ $product->product_code }}</span></p>
                <p class="mb-2"><strong class="text-primary">Price:</strong> <span class="text-success" style="font-weight: bold;">${{ number_format($product->price, 2) }}</span></p>
            </div>
            <div class="col-md-6">
                <p class="mb-2"><strong class="text-primary">Current Stock:</strong> 
                    @if($product->current_stock > 10)
                        <span class="badge bg-success">{{ $product->current_stock }} units</span>
                    @elseif($product->current_stock > 0)
                        <span class="badge bg-warning">{{ $product->current_stock }} units</span>
                    @else
                        <span class="badge bg-danger">Out of Stock</span>
                    @endif
                </p>
            </div>
        </div>
    </div>
</div>

<h3 class="mb-3">Suppliers</h3>
<div class="table-responsive mb-4">
    <table class="table-hover">
        <thead>
            <tr>
                <th>Supplier Name</th>
                <th>Quantity Delivered</th>
                <th>Delivery Reference</th>
            </tr>
        </thead>
        <tbody>
            @forelse($suppliers as $supplier)
                <tr>
                    <td><strong>{{ $supplier->supplier_name }}</strong></td>
                    <td>{{ $supplier->pivot->quantity }} units</td>
                    <td>{{ $supplier->pivot->delivery_reference }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center text-muted">No suppliers for this product yet</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<h3 class="mb-3">Stock History</h3>
<div class="table-responsive">
    <table class="table-hover">
        <thead>
            <tr>
                <th>Supplier</th>
                <th>Quantity</th>
                <th>Delivery Reference</th>
            </tr>
        </thead>
        <tbody>
            @forelse($stockHistory as $entry)
                <tr>
                    <td><strong>{{ $entry->supplier->supplier_name }}</strong></td>
                    <td>{{ $entry->quantity }} units</td>
                    <td>{{ $entry->delivery_reference }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center text-muted">No stock history available</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection