@extends('layouts.app')

@section('title', 'Add Stock Entry - Canteen Inventory')

@section('content')
<div class="mb-4">
    <a href="{{ route('stock-entries.index') }}" class="btn btn-outline-primary btn-sm mb-3">← Back to Stock Entries</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <h1 style="margin-top: 0;">Add New Stock Entry</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Please fix the following errors:</strong>
                <ul style="margin-top: 0.5rem; margin-bottom: 0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('stock-entries.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="product_id" class="form-label">Product</label>
                <select name="product_id" class="form-select @error('product_id') is-invalid @enderror" required>
                    <option value="" selected disabled>Select a product...</option>
                    @foreach(App\Models\Product::all() as $product)
                        <option value="{{ $product->id }}" @if(old('product_id') == $product->id) selected @endif>
                            {{ $product->product_name }} (Code: {{ $product->product_code }})
                        </option>
                    @endforeach
                </select>
                @error('product_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="supplier_id" class="form-label">Supplier</label>
                <select name="supplier_id" class="form-select @error('supplier_id') is-invalid @enderror" required>
                    <option value="" selected disabled>Select a supplier...</option>
                    @foreach(App\Models\Supplier::all() as $supplier)
                        <option value="{{ $supplier->id }}" @if(old('supplier_id') == $supplier->id) selected @endif>
                            {{ $supplier->supplier_name }} (Code: {{ $supplier->supplier_code }})
                        </option>
                    @endforeach
                </select>
                @error('supplier_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="quantity" class="form-label">Quantity</label>
                <input type="number" name="quantity" class="form-control @error('quantity') is-invalid @enderror" 
                       min="1" value="{{ old('quantity') }}" required>
                @error('quantity')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="delivery_reference" class="form-label">Delivery Reference</label>
                <input type="text" name="delivery_reference" class="form-control @error('delivery_reference') is-invalid @enderror" 
                       placeholder="e.g., DEL-001234" value="{{ old('delivery_reference') }}" required>
                @error('delivery_reference')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">Save Stock Entry</button>
                <a href="{{ route('stock-entries.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection