<?php

namespace App\Models;

use App\Enums\DeploymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KubernetesDeployment extends Model
{
    use HasFactory;

    protected $fillable = [
        'cluster_id',
        'name',
        'namespace',
        'image',
        'replicas',
        'available_replicas',
        'status',
        'labels',
        'selector',
        'strategy',
    ];

    protected function casts(): array
    {
        return [
            'status' => DeploymentStatus::class,
            'replicas' => 'integer',
            'available_replicas' => 'integer',
            'labels' => 'array',
            'selector' => 'array',
        ];
    }

    public function cluster(): BelongsTo
    {
        return $this->belongsTo(KubernetesCluster::class, 'cluster_id');
    }

    public function pods(): HasMany
    {
        return $this->hasMany(KubernetesPod::class, 'deployment_id');
    }

    public function isAvailable(): bool
    {
        return $this->status === DeploymentStatus::AVAILABLE;
    }

    public function getReadyString(): string
    {
        return "{$this->available_replicas}/{$this->replicas}";
    }
}
