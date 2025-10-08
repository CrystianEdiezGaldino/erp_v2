<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'category_id',
        'sale_price',
        'cost_price',
        'profit_margin',
        'barcode',
        'sku',
        'image',
        'preparation_time',
        'available',
        'active',
        'sort_order'
    ];

    protected $casts = [
        'sale_price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'profit_margin' => 'decimal:2',
        'preparation_time' => 'integer',
        'available' => 'boolean',
        'active' => 'boolean',
        'sort_order' => 'integer'
    ];

    // Relacionamentos
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function compositions()
    {
        return $this->hasMany(ProductComposition::class);
    }

    public function ingredients()
    {
        return $this->belongsToMany(Ingredient::class, 'product_compositions')
                    ->withPivot('quantity', 'cost')
                    ->withTimestamps();
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeAvailable($query)
    {
        return $query->where('available', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    // Accessors
    public function getProfitAttribute()
    {
        return $this->sale_price - $this->cost_price;
    }

    public function getFormattedSalePriceAttribute()
    {
        return 'R$ ' . number_format($this->sale_price, 2, ',', '.');
    }

    public function getFormattedCostPriceAttribute()
    {
        return 'R$ ' . number_format($this->cost_price, 2, ',', '.');
    }

    public function getFormattedProfitAttribute()
    {
        return 'R$ ' . number_format($this->profit, 2, ',', '.');
    }

    public function getCanBeProducedAttribute()
    {
        foreach ($this->compositions as $composition) {
            if ($composition->ingredient->current_stock < $composition->quantity) {
                return false;
            }
        }
        return true;
    }

    // Métodos
    public function calculateCostPrice()
    {
        $totalCost = $this->compositions->sum(function ($composition) {
            return $composition->quantity * $composition->ingredient->cost_per_unit;
        });

        $this->update(['cost_price' => $totalCost]);
        return $totalCost;
    }

    public function updateProfitMargin()
    {
        if ($this->cost_price > 0) {
            $margin = (($this->sale_price - $this->cost_price) / $this->cost_price) * 100;
            $this->update(['profit_margin' => $margin]);
            return $margin;
        }
        return 0;
    }
}
