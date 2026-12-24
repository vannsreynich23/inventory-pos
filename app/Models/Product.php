<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    // stock_qty is left out on purpose: only stock actions may change it
    protected $fillable = ['category_id', 'sku', 'name', 'image', 'unit_price', 'min_stock'];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'stock_qty'  => 'integer',
        'min_stock'  => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    // Used in Blade as $product->status
    public function getStatusAttribute(): string
    {
        if ($this->stock_qty === 0) {
            return 'Out of Stock';
        }

        return $this->stock_qty <= $this->min_stock ? 'Low Stock' : 'In Stock';
    }
}
