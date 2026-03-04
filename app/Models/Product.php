<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_code',
        'product_name',
        'price',
        'current_stock',
    ];

    // Many-to-Many with Supplier through stock_entries
    public function suppliers()
    {
        return $this->belongsToMany(Supplier::class, 'stock_entries')
                    ->withPivot('quantity', 'delivery_reference')
                    ->withTimestamps();
    }

    // One-to-Many with StockEntry
    public function stockEntries()
    {
        return $this->hasMany(StockEntry::class);
    }
}
