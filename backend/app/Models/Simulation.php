<?php

namespace App\Models;

use App\Enums\SimulationType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Simulation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'type',
        'is_active',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public function getRouteKeyName()
    {
        return 'uuid';
    }

    protected function casts(): array
    {
        return [
            'type' => SimulationType::class,
            'is_active' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function dockerContainers(): HasMany
    {
        return $this->hasMany(DockerContainer::class);
    }

    public function kubernetesCluster(): HasOne
    {
        return $this->hasOne(KubernetesCluster::class);
    }

    public function commandHistories(): HasMany
    {
        return $this->hasMany(CommandHistory::class);
    }

    public function isDocker(): bool
    {
        return $this->type === SimulationType::DOCKER;
    }

    public function isKubernetes(): bool
    {
        return $this->type === SimulationType::KUBERNETES;
    }
}
