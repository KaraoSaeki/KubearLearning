<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function simulations(): HasMany
    {
        return $this->hasMany(Simulation::class);
    }

    public function savedArchitectures(): HasMany
    {
        return $this->hasMany(SavedArchitecture::class);
    }

    public function commandHistories(): HasMany
    {
        return $this->hasMany(CommandHistory::class);
    }
}
