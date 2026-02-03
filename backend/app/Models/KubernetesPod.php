<?php

namespace App\Models;

use App\Enums\PodStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KubernetesPod extends Model
{
    use HasFactory;

    protected $fillable = [
        'cluster_id',
        'deployment_id',
        'name',
        'namespace',
        'image',
        'status',
        'ip_address',
        'node_name',
        'restart_count',
        'labels',
        'started_at',
        'ready',
    ];

    protected function casts(): array
    {
        return [
            'status' => PodStatus::class,
            'restart_count' => 'integer',
            'labels' => 'array',
            'started_at' => 'datetime',
            'ready' => 'boolean',
        ];
    }

    public function cluster(): BelongsTo
    {
        return $this->belongsTo(KubernetesCluster::class, 'cluster_id');
    }

    public function deployment(): BelongsTo
    {
        return $this->belongsTo(KubernetesDeployment::class, 'deployment_id');
    }

    public function isRunning(): bool
    {
        return $this->status === PodStatus::RUNNING;
    }

    public function getAge(): string
    {
        if (!$this->created_at) {
            return '0s';
        }

        $diff = now()->diff($this->created_at);
        
        if ($diff->d > 0) {
            return "{$diff->d}d";
        } elseif ($diff->h > 0) {
            return "{$diff->h}h";
        } elseif ($diff->i > 0) {
            return "{$diff->i}m";
        } else {
            return "{$diff->s}s";
        }
    }

    public function getReadyString(): string
    {
        return $this->ready ? '1/1' : '0/1';
    }

    public static function generatePodName(string $deploymentName): string
    {
        $hash = substr(md5(uniqid()), 0, 5);
        $suffix = substr(md5(rand()), 0, 5);
        return "{$deploymentName}-{$hash}-{$suffix}";
    }

    public static function generateIpAddress(): string
    {
        return "10.244." . rand(0, 255) . "." . rand(1, 254);
    }
}
