<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'cash_opening_id',
        'user_id',
        'type',
        'amount',
        'reason',
        'notes',
        'movement_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'movement_at' => 'datetime',
    ];

    /**
     * Relacionamento com abertura de caixa
     */
    public function cashOpening()
    {
        return $this->belongsTo(CashOpening::class);
    }

    /**
     * Relacionamento com usuário
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Verifica se é uma retirada
     */
    public function isWithdrawal()
    {
        return $this->type === 'withdrawal';
    }

    /**
     * Verifica se é um depósito
     */
    public function isDeposit()
    {
        return $this->type === 'deposit';
    }

    /**
     * Scope para retiradas
     */
    public function scopeWithdrawals($query)
    {
        return $query->where('type', 'withdrawal');
    }

    /**
     * Scope para depósitos
     */
    public function scopeDeposits($query)
    {
        return $query->where('type', 'deposit');
    }

    /**
     * Scope para ordenação por data
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('movement_at', 'desc');
    }
}
