<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductComposition extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'ingredient_id',
        'quantity',
        'cost'
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
        'cost' => 'decimal:2'
    ];

    // Relacionamentos
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function ingredient()
    {
        return $this->belongsTo(Ingredient::class);
    }

    // Accessors
    public function getTotalCostAttribute()
    {
        return $this->quantity * $this->ingredient->cost_per_unit;
    }

    public function getFormattedQuantityAttribute()
    {
        return number_format($this->quantity, 3, ',', '.') . ' ' . $this->ingredient->unit;
    }

    public function getFormattedCostAttribute()
    {
        return 'R$ ' . number_format($this->total_cost, 2, ',', '.');
    }

    // Métodos
    public function updateCost()
    {
        $this->update(['cost' => $this->total_cost]);
        return $this->cost;
    }

    public function checkAvailability()
    {
        return $this->ingredient->current_stock >= $this->quantity;
    }
}
