@extends('layouts.app')

@section('title', 'Products - Canteen Inventory Management System')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h1>Products</h1>
        <p class="text-muted">View and manage all canteen products inventory.</p>
    </div>
</div>

<div class="table-responsive">
    <table class="table-hover">
        <thead>
            <tr>
                <th>Code</th>
                <th>Name</th>
                <th>Price</th>
                <th>Current Stock</th>
                <th style="text-align: center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td><span class="badge bg-secondary">{{ $product->product_code }}</span></td>
                <td><strong>{{ $product->product_name }}</strong></td>
                <td>${{ number_format($product->price, 2) }}</td>
                <td>
                    @if($product->current_stock > 10)
                        <span class="badge bg-success">{{ $product->current_stock }}</span>
                    @elseif($product->current_stock > 0)
                        <span class="badge bg-warning">{{ $product->current_stock }}</span>
                    @else
                        <span class="badge bg-danger">Out of Stock</span>
                    @endif
                </td>
                <td style="text-align: center;">
                    <a href="{{ route('products.show', $product->id) }}" class="btn btn-primary btn-sm">View Details</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection