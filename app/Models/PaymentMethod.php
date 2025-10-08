<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'display_name',
        'description',
        'requires_change',
        'requires_authorization',
        'fee_percentage',
        'fee_fixed',
        'active',
        'sort_order',
    ];

    protected $casts = [
        'requires_change' => 'boolean',
        'requires_authorization' => 'boolean',
        'active' => 'boolean',
        'fee_percentage' => 'decimal:2',
        'fee_fixed' => 'decimal:2',
    ];

    /**
     * Relacionamento com pagamentos
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Calcula a taxa para um valor
     */
    public function calculateFee($amount)
    {
        $fee = 0;
        
        if ($this->fee_percentage > 0) {
            $fee += ($amount * $this->fee_percentage / 100);
        }
        
        if ($this->fee_fixed > 0) {
            $fee += $this->fee_fixed;
        }
        
        return $fee;
    }

    /**
     * Scope para métodos ativos
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    /**
     * Scope para ordenação
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('display_name');
    }
}
