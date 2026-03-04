@extends('layouts.app')

@section('title', $supplier->supplier_name . ' - Canteen Inventory')

@section('content')
<div class="mb-4">
    <a href="{{ route('suppliers.index') }}" class="btn btn-outline-primary btn-sm mb-3">← Back to Suppliers</a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h1 style="margin-top: 0;">{{ $supplier->supplier_name }}</h1>
        <div class="row">
            <div class="col-md-6">
                <p class="mb-2"><strong class="text-primary">Supplier Code:</strong> <span class="badge bg-secondary">{{ $supplier->supplier_code }}</span></p>
                <p class="mb-2"><strong class="text-primary">Email:</strong> <a href="mailto:{{ $supplier->contract_email }}">{{ $supplier->contract_email }}</a></p>
            </div>
            <div class="col-md-6">
                <p class="mb-2"><strong class="text-primary">Contact Number:</strong> <a href="tel:{{ $supplier->contact_number }}">{{ $supplier->contact_number }}</a></p>
            </div>
        </div>
    </div>
</div>

<h3 class="mb-3">Products Supplied</h3>
<div class="table-responsive mb-4">
    <table class="table-hover">
        <thead>
            <tr>
                <th>Product Name</th>
                <th>Quantity Delivered</th>
                <th>Delivery Reference</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
                <tr>
                    <td><strong>{{ $product->product_name }}</strong></td>
                    <td>{{ $product->pivot->quantity }} units</td>
                    <td>{{ $product->pivot->delivery_reference }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center text-muted">No products supplied yet</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<h3 class="mb-3">Stock Entries</h3>
<div class="table-responsive">
    <table class="table-hover">
        <thead>
            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Delivery Reference</th>
            </tr>
        </thead>
        <tbody>
            @forelse($stockEntries as $entry)
                <tr>
                    <td><strong>{{ $entry->product->product_name }}</strong></td>
                    <td>{{ $entry->quantity }} units</td>
                    <td>{{ $entry->delivery_reference }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center text-muted">No stock entries available</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection