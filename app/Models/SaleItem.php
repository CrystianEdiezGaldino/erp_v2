<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'product_name',
        'product_code',
        'unit_price',
        'quantity',
        'subtotal',
        'notes',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'quantity' => 'decimal:3',
        'subtotal' => 'decimal:2',
    ];

    /**
     * Relacionamento com venda
     */
    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    /**
     * Calcula o subtotal automaticamente
     */
    public function calculateSubtotal()
    {
        return $this->unit_price * $this->quantity;
    }

    /**
     * Atualiza o subtotal baseado no preço e quantidade
     */
    public function updateSubtotal()
    {
        $this->subtotal = $this->calculateSubtotal();
        return $this;
    }

    /**
     * Boot do model para calcular subtotal automaticamente
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($saleItem) {
            $saleItem->subtotal = $saleItem->calculateSubtotal();
        });
    }
}
