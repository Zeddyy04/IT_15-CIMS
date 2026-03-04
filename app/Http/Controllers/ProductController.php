<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\StockEntry;


class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with('suppliers')->get();
        return view('products.index', compact('products'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $validated = $request->validate([
        'product_id' => 'required|exists:products,id',
        'supplier_id' => 'required|exists:suppliers,id',
        'quantity' => 'required|integer|min:1',
        'delivery_reference' => 'required|unique:stock_entries,delivery_reference',
    ]);

    // If validation passes, continue saving
    $stockEntry = StockEntry::create($validated);

    // Update product stock
    $product = Product::find($validated['product_id']);
    $product->increment('current_stock', $validated['quantity']);

    return redirect()->route('stock-entries.index')
                     ->with('success', 'Stock entry recorded successfully!');

    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $suppliers = $product->suppliers;
        $stockHistory = $product->stockEntries;
        return view('products.show', compact('product', 'suppliers', 'stockHistory'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
