<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashOpening extends Model
{
    use HasFactory;

    protected $fillable = [
        'cash_register_id',
        'user_id',
        'initial_amount',
        'opened_at',
        'notes',
    ];

    protected $casts = [
        'initial_amount' => 'decimal:2',
        'opened_at' => 'datetime',
    ];

    /**
     * Relacionamento com caixa
     */
    public function cashRegister()
    {
        return $this->belongsTo(CashRegister::class);
    }

    /**
     * Relacionamento com usuário
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relacionamento com fechamento de caixa
     */
    public function cashClosing()
    {
        return $this->hasOne(CashClosing::class);
    }

    /**
     * Relacionamento com movimentações
     */
    public function cashMovements()
    {
        return $this->hasMany(CashMovement::class);
    }

    /**
     * Relacionamento com vendas
     */
    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    /**
     * Verifica se o caixa está fechado
     */
    public function isClosed()
    {
        return $this->cashClosing()->exists();
    }

    /**
     * Calcula o total de vendas
     */
    public function getTotalSalesAttribute()
    {
        return $this->sales()->sum('total_amount');
    }

    /**
     * Calcula o total de movimentações
     */
    public function getTotalMovementsAttribute()
    {
        $withdrawals = $this->cashMovements()->where('type', 'withdrawal')->sum('amount');
        $deposits = $this->cashMovements()->where('type', 'deposit')->sum('amount');
        
        return $deposits - $withdrawals;
    }

    /**
     * Calcula o valor esperado no caixa
     */
    public function getExpectedAmountAttribute()
    {
        return $this->initial_amount + $this->total_sales + $this->total_movements;
    }
}
