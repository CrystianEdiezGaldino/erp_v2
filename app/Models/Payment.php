<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'payment_method_id',
        'amount',
        'received_amount',
        'change_amount',
        'authorization_code',
        'transaction_id',
        'payment_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'received_amount' => 'decimal:2',
        'change_amount' => 'decimal:2',
        'payment_date' => 'datetime',
    ];

    /**
     * Relacionamento com venda
     */
    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    /**
     * Relacionamento com método de pagamento
     */
    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    /**
     * Verifica se o pagamento requer troco
     */
    public function requiresChange()
    {
        return $this->paymentMethod->requires_change && $this->received_amount > $this->amount;
    }

    /**
     * Calcula o troco automaticamente
     */
    public function calculateChange()
    {
        if (!$this->requiresChange()) {
            return 0;
        }
        
        return max(0, $this->received_amount - $this->amount);
    }

    /**
     * Verifica se o pagamento requer autorização
     */
    public function requiresAuthorization()
    {
        return $this->paymentMethod->requires_authorization;
    }

    /**
     * Boot do model para calcular troco automaticamente
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($payment) {
            if ($payment->paymentMethod && $payment->paymentMethod->requires_change) {
                $payment->change_amount = $payment->calculateChange();
            }
        });
    }
}
