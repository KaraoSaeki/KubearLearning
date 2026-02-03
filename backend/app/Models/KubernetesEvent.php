<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KubernetesEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'cluster_id',
        'type',
        'reason',
        'message',
        'object_kind',
        'object_name',
        'namespace',
        'count',
        'first_timestamp',
        'last_timestamp',
    ];

    protected function casts(): array
    {
        return [
            'count' => 'integer',
            'first_timestamp' => 'datetime',
            'last_timestamp' => 'datetime',
        ];
    }

    public function cluster(): BelongsTo
    {
        return $this->belongsTo(KubernetesCluster::class, 'cluster_id');
    }

    public static function createEvent(
        int $clusterId,
        string $type,
        string $reason,
        string $message,
        string $objectKind,
        string $objectName,
        string $namespace = 'default'
    ): self {
        return self::create([
            'cluster_id' => $clusterId,
            'type' => $type,
            'reason' => $reason,
            'message' => $message,
            'object_kind' => $objectKind,
            'object_name' => $objectName,
            'namespace' => $namespace,
            'count' => 1,
            'first_timestamp' => now(),
            'last_timestamp' => now(),
        ]);
    }
}
