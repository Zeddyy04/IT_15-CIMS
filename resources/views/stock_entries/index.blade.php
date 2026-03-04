@extends('layouts.app')

@section('title', 'Stock Entries - Canteen Inventory Management System')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h1>Stock Entries</h1>
        <p class="text-muted">Monitor stock levels and incoming deliveries.</p>
    </div>
    <div class="col-md-4 text-md-end">
        <a href="{{ route('stock-entries.create') }}" class="btn btn-success">+ Add Stock Entry</a>
    </div>
</div>

<div class="table-responsive">
    <table class="table-hover">
        <thead>
            <tr>
                <th>Product</th>
                <th>Supplier</th>
                <th>Quantity</th>
                <th>Delivery Reference</th>
            </tr>
        </thead>
        <tbody>
            @forelse($stockEntries as $entry)
            <tr>
                <td><strong>{{ $entry->product->product_name }}</strong></td>
                <td>{{ $entry->supplier->supplier_name }}</td>
                <td><span class="badge bg-info">{{ $entry->quantity }} units</span></td>
                <td><code>{{ $entry->delivery_reference }}</code></td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center text-muted" style="padding: 2rem 1rem;">
                    <p>No stock entries yet. <a href="{{ route('stock-entries.create') }}">Create one now</a></p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection