<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    use HasFactory;

    const TYPE_IN = 'in';
    const TYPE_OUT = 'out';

    const REASON_PURCHASE = 'purchase';
    const REASON_SALE = 'sale';
    const REASON_ADJUSTMENT = 'adjustment';
    const REASON_PRODUCTION = 'production';
    const REASON_WASTE = 'waste';
    const REASON_RETURN = 'return';

    protected $fillable = [
        'ingredient_id',
        'type',
        'reason',
        'quantity',
        'unit_cost',
        'total_cost',
        'stock_before',
        'stock_after',
        'user_id',
        'sale_id',
        'notes'
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
        'unit_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'stock_before' => 'decimal:3',
        'stock_after' => 'decimal:3'
    ];

    // Relacionamentos
    public function ingredient()
    {
        return $this->belongsTo(Ingredient::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeIn($query)
    {
        return $query->where('type', self::TYPE_IN);
    }

    public function scopeOut($query)
    {
        return $query->where('type', self::TYPE_OUT);
    }

    public function scopeByReason($query, $reason)
    {
        return $query->where('reason', $reason);
    }

    public function scopeByIngredient($query, $ingredientId)
    {
        return $query->where('ingredient_id', $ingredientId);
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    // Accessors
    public function getFormattedQuantityAttribute()
    {
        return number_format($this->quantity, 3, ',', '.') . ' ' . $this->ingredient->unit;
    }

    public function getFormattedTotalCostAttribute()
    {
        return 'R$ ' . number_format($this->total_cost, 2, ',', '.');
    }

    public function getTypeDescriptionAttribute()
    {
        return $this->type === self::TYPE_IN ? 'Entrada' : 'Saída';
    }

    public function getReasonDescriptionAttribute()
    {
        $reasons = [
            self::REASON_PURCHASE => 'Compra',
            self::REASON_SALE => 'Venda',
            self::REASON_ADJUSTMENT => 'Ajuste',
            self::REASON_PRODUCTION => 'Produção',
            self::REASON_WASTE => 'Perda',
            self::REASON_RETURN => 'Devolução'
        ];

        return $reasons[$this->reason] ?? $this->reason;
    }

    // Métodos estáticos
    public static function getTypes()
    {
        return [
            self::TYPE_IN => 'Entrada',
            self::TYPE_OUT => 'Saída'
        ];
    }

    public static function getReasons()
    {
        return [
            self::REASON_PURCHASE => 'Compra',
            self::REASON_SALE => 'Venda',
            self::REASON_ADJUSTMENT => 'Ajuste',
            self::REASON_PRODUCTION => 'Produção',
            self::REASON_WASTE => 'Perda',
            self::REASON_RETURN => 'Devolução'
        ];
    }
}
