<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryAdjustment extends Model
{
    use HasFactory;

    const TYPE_INCREASE = 'increase';
    const TYPE_DECREASE = 'decrease';

    const REASON_COUNT = 'count';
    const REASON_DAMAGE = 'damage';
    const REASON_EXPIRY = 'expiry';
    const REASON_THEFT = 'theft';
    const REASON_CORRECTION = 'correction';

    protected $fillable = [
        'ingredient_id',
        'type',
        'reason',
        'quantity_before',
        'quantity_after',
        'difference',
        'unit_cost',
        'total_impact',
        'user_id',
        'notes'
    ];

    protected $casts = [
        'quantity_before' => 'decimal:3',
        'quantity_after' => 'decimal:3',
        'difference' => 'decimal:3',
        'unit_cost' => 'decimal:2',
        'total_impact' => 'decimal:2'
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
    public function scopeIncrease($query)
    {
        return $query->where('type', self::TYPE_INCREASE);
    }

    public function scopeDecrease($query)
    {
        return $query->where('type', self::TYPE_DECREASE);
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
    public function getFormattedDifferenceAttribute()
    {
        $sign = $this->type === self::TYPE_INCREASE ? '+' : '-';
        return $sign . number_format(abs($this->difference), 3, ',', '.') . ' ' . $this->ingredient->unit;
    }

    public function getFormattedTotalImpactAttribute()
    {
        $sign = $this->total_impact >= 0 ? '+' : '-';
        return $sign . 'R$ ' . number_format(abs($this->total_impact), 2, ',', '.');
    }

    public function getTypeDescriptionAttribute()
    {
        return $this->type === self::TYPE_INCREASE ? 'Aumento' : 'Redução';
    }

    public function getReasonDescriptionAttribute()
    {
        $reasons = [
            self::REASON_COUNT => 'Contagem',
            self::REASON_DAMAGE => 'Avaria',
            self::REASON_EXPIRY => 'Vencimento',
            self::REASON_THEFT => 'Furto',
            self::REASON_CORRECTION => 'Correção'
        ];

        return $reasons[$this->reason] ?? $this->reason;
    }

    // Métodos estáticos
    public static function getTypes()
    {
        return [
            self::TYPE_INCREASE => 'Aumento',
            self::TYPE_DECREASE => 'Redução'
        ];
    }

    public static function getReasons()
    {
        return [
            self::REASON_COUNT => 'Contagem',
            self::REASON_DAMAGE => 'Avaria',
            self::REASON_EXPIRY => 'Vencimento',
            self::REASON_THEFT => 'Furto',
            self::REASON_CORRECTION => 'Correção'
        ];
    }

    // Métodos
    public function calculateImpact()
    {
        $this->total_impact = $this->difference * $this->unit_cost;
        $this->save();
        return $this->total_impact;
    }
}
