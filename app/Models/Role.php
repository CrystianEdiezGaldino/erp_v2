<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Role extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'display_name',
        'description',
        'active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'active' => 'boolean',
    ];

    /**
     * Relacionamento com usuários
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->withPivot(['assigned_at', 'assigned_by', 'active'])
            ->withTimestamps();
    }

    /**
     * Relacionamento com permissões
     */
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'role_permission')
            ->withPivot(['assigned_at', 'assigned_by', 'active'])
            ->withTimestamps();
    }

    /**
     * Usuários ativos com este papel
     */
    public function activeUsers(): BelongsToMany
    {
        return $this->users()->wherePivot('active', true);
    }

    /**
     * Permissões ativas deste papel
     */
    public function activePermissions(): BelongsToMany
    {
        return $this->permissions()->wherePivot('active', true);
    }

    /**
     * Scope para papéis ativos
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }
}
