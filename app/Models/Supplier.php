<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'supplier_code',
        'supplier_name',
        'contract_email',
        'contact_number',
    ];

    // Many-to-Many with Product through stock_entries
    public function products()
    {
        return $this->belongsToMany(Product::class, 'stock_entries')
                    ->withPivot('quantity', 'delivery_reference')
                    ->withTimestamps();
    }

    // One-to-Many with StockEntry
    public function stockEntries()
    {
        return $this->hasMany(StockEntry::class);
    }
}