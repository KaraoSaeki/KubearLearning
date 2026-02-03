<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KubernetesCluster extends Model
{
    use HasFactory;

    protected $fillable = [
        'simulation_id',
        'name',
        'namespace',
        'api_version',
    ];

    public function simulation(): BelongsTo
    {
        return $this->belongsTo(Simulation::class);
    }

    public function deployments(): HasMany
    {
        return $this->hasMany(KubernetesDeployment::class, 'cluster_id');
    }

    public function pods(): HasMany
    {
        return $this->hasMany(KubernetesPod::class, 'cluster_id');
    }

    public function events(): HasMany
    {
        return $this->hasMany(KubernetesEvent::class, 'cluster_id');
    }
}
