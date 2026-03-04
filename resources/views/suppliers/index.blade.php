@extends('layouts.app')

@section('title', 'Suppliers - Canteen Inventory Management System')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h1>Suppliers</h1>
        <p class="text-muted">Keep track of supplier details and contacts.</p>
    </div>
</div>

<div class="table-responsive">
    <table class="table-hover">
        <thead>
            <tr>
                <th>Code</th>
                <th>Name</th>
                <th>Email</th>
                <th>Contact</th>
                <th style="text-align: center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($suppliers as $supplier)
            <tr>
                <td><span class="badge bg-secondary">{{ $supplier->supplier_code }}</span></td>
                <td><strong>{{ $supplier->supplier_name }}</strong></td>
                <td><a href="mailto:{{ $supplier->contract_email }}">{{ $supplier->contract_email }}</a></td>
                <td><a href="tel:{{ $supplier->contact_number }}">{{ $supplier->contact_number }}</a></td>
                <td style="text-align: center;">
                    <a href="{{ route('suppliers.show', $supplier->id) }}" class="btn btn-primary btn-sm">View Details</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection