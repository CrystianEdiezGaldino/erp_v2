<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ingredient extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'unit',
        'current_stock',
        'minimum_stock',
        'cost_per_unit',
        'expiry_date',
        'supplier_id',
        'barcode',
        'perishable',
        'active'
    ];

    protected $casts = [
        'current_stock' => 'decimal:3',
        'minimum_stock' => 'decimal:3',
        'cost_per_unit' => 'decimal:2',
        'expiry_date' => 'date',
        'perishable' => 'boolean',
        'active' => 'boolean'
    ];

    // Relacionamentos
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function productCompositions()
    {
        return $this->hasMany(ProductComposition::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function inventoryAdjustments()
    {
        return $this->hasMany(InventoryAdjustment::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeLowStock($query)
    {
        return $query->whereRaw('current_stock <= minimum_stock');
    }

    public function scopePerishable($query)
    {
        return $query->where('perishable', true);
    }

    public function scopeExpiringSoon($query, $days = 7)
    {
        return $query->where('perishable', true)
                    ->whereNotNull('expiry_date')
                    ->where('expiry_date', '<=', now()->addDays($days));
    }

    // Accessors
    public function getIsLowStockAttribute()
    {
        return $this->current_stock <= $this->minimum_stock;
    }

    public function getIsActiveAttribute(): bool
    {
        return (bool) $this->active;
    }

    public function getIsExpiredAttribute()
    {
        return $this->perishable && $this->expiry_date && $this->expiry_date < now();
    }

    public function getStockValueAttribute()
    {
        return $this->current_stock * $this->cost_per_unit;
    }
}
