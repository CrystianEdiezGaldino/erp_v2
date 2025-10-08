<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashRegister extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'description',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    /**
     * Get the cash openings for the register
     */
    public function cashOpenings()
    {
        return $this->hasMany(CashOpening::class);
    }

    /**
     * Get the current opening for the register
     */
    public function currentOpening()
    {
        return $this->hasOne(CashOpening::class)
            ->whereDoesntHave('cashClosing')
            ->latest('opened_at');
    }

    /**
     * Check if the register is currently open
     */
    public function isOpen()
    {
        return $this->currentOpening()->exists();
    }
}
