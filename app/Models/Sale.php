<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_number',
        'cash_opening_id',
        'user_id',
        'subtotal',
        'discount_amount',
        'total_amount',
        'status',
        'customer_name',
        'customer_document',
        'notes',
        'sale_date',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'sale_date' => 'datetime',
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
     * Relacionamento com itens da venda
     */
    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }

    /**
     * Relacionamento com pagamentos
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Verifica se a venda está finalizada
     */
    public function isCompleted()
    {
        return $this->status === 'completed';
    }

    /**
     * Verifica se a venda está cancelada
     */
    public function isCancelled()
    {
        return $this->status === 'cancelled';
    }

    /**
     * Verifica se a venda está pendente
     */
    public function isPending()
    {
        return $this->status === 'pending';
    }

    /**
     * Calcula o total dos pagamentos
     */
    public function getTotalPaidAttribute()
    {
        return $this->payments()->sum('amount');
    }

    /**
     * Verifica se a venda está totalmente paga
     */
    public function isFullyPaid()
    {
        return $this->total_paid >= $this->total_amount;
    }

    /**
     * Calcula o valor restante a pagar
     */
    public function getRemainingAmountAttribute()
    {
        return max(0, $this->total_amount - $this->total_paid);
    }

    /**
     * Scope para vendas por status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope para vendas do dia
     */
    public function scopeToday($query)
    {
        return $query->whereDate('sale_date', today());
    }

    /**
     * Scope para ordenação por data
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sale_date', 'desc');
    }
}
