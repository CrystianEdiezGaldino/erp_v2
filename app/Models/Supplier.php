<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'company_name',
        'cnpj',
        'cpf',
        'email',
        'phone',
        'whatsapp',
        'address',
        'city',
        'state',
        'zip_code',
        'notes',
        'active'
    ];

    protected $casts = [
        'active' => 'boolean'
    ];

    // Relacionamentos
    public function ingredients()
    {
        return $this->hasMany(Ingredient::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    // Accessors
    public function getFormattedCnpjAttribute()
    {
        if (!$this->cnpj) return null;
        return preg_replace('/(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/', '$1.$2.$3/$4-$5', $this->cnpj);
    }

    public function getFormattedCpfAttribute()
    {
        if (!$this->cpf) return null;
        return preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4', $this->cpf);
    }

    public function getFormattedPhoneAttribute()
    {
        if (!$this->phone) return null;
        return preg_replace('/(\d{2})(\d{4,5})(\d{4})/', '($1) $2-$3', $this->phone);
    }
}
