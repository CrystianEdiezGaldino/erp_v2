<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'cpf',
        'phone',
        'birth_date',
        'hire_date',
        'salary',
        'active',
        'avatar',
        'notes',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'birth_date' => 'date',
        'hire_date' => 'date',
        'last_login_at' => 'datetime',
        'active' => 'boolean',
        'salary' => 'decimal:2',
    ];

    /**
     * Vendas em que o usuário é o vendedor/atendente
     */
    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    /**
     * Relacionamento com papéis
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class)
            ->withPivot(['assigned_at', 'assigned_by', 'active'])
            ->withTimestamps();
    }

    /**
     * Papéis ativos do usuário
     */
    public function activeRoles(): BelongsToMany
    {
        return $this->roles()->wherePivot('active', true);
    }

    /**
     * Verifica se o usuário tem um papel específico
     */
    public function hasRole(string $roleName): bool
    {
        return $this->activeRoles()->where('name', $roleName)->exists();
    }

    /**
     * Verifica se o usuário tem uma permissão específica
     */
    public function hasPermission(string $permissionName): bool
    {
        return $this->activeRoles()
            ->with(['activePermissions' => function ($query) use ($permissionName) {
                $query->where('name', $permissionName);
            }])
            ->get()
            ->pluck('activePermissions')
            ->flatten()
            ->isNotEmpty();
    }

    /**
     * Scope para usuários ativos
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    /**
     * Atualiza o último login
     */
    public function updateLastLogin()
    {
        $this->update(['last_login_at' => now()]);
    }
}
