<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashClosing extends Model
{
    use HasFactory;

    protected $fillable = [
        'cash_opening_id',
        'user_id',
        'expected_amount',
        'actual_amount',
        'difference',
        'total_sales',
        'total_withdrawals',
        'total_deposits',
        'closed_at',
        'notes',
    ];

    protected $casts = [
        'expected_amount' => 'decimal:2',
        'actual_amount' => 'decimal:2',
        'difference' => 'decimal:2',
        'total_sales' => 'decimal:2',
        'total_withdrawals' => 'decimal:2',
        'total_deposits' => 'decimal:2',
        'closed_at' => 'datetime',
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
     * Verifica se há diferença no fechamento
     */
    public function hasDifference()
    {
        return abs($this->difference) > 0.01; // Considera diferenças maiores que 1 centavo
    }

    /**
     * Verifica se a diferença é positiva (sobra)
     */
    public function hasPositiveDifference()
    {
        return $this->difference > 0.01;
    }

    /**
     * Verifica se a diferença é negativa (falta)
     */
    public function hasNegativeDifference()
    {
        return $this->difference < -0.01;
    }

    /**
     * Calcula a diferença automaticamente
     */
    public function calculateDifference()
    {
        return $this->actual_amount - $this->expected_amount;
    }
}
