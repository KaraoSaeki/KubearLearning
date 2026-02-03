<?php

namespace App\Models;

use App\Enums\ContainerStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DockerContainer extends Model
{
    use HasFactory;

    protected $fillable = [
        'simulation_id',
        'container_id',
        'name',
        'image',
        'command',
        'status',
        'ports',
        'environment',
        'logs',
        'exit_code',
        'started_at',
        'finished_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => ContainerStatus::class,
            'ports' => 'array',
            'environment' => 'array',
            'exit_code' => 'integer',
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
        ];
    }

    public function simulation(): BelongsTo
    {
        return $this->belongsTo(Simulation::class);
    }

    public function isRunning(): bool
    {
        return $this->status === ContainerStatus::RUNNING;
    }

    public function getShortId(): string
    {
        return substr($this->container_id, 0, 12);
    }

    public function appendLog(string $message): void
    {
        $timestamp = now()->format('Y-m-d H:i:s');
        $this->logs = ($this->logs ?? '') . "[{$timestamp}] {$message}\n";
        $this->save();
    }

    public function generateUptime(): string
    {
        if (!$this->started_at || !$this->isRunning()) {
            return '';
        }

        $diff = now()->diff($this->started_at);
        
        if ($diff->d > 0) {
            return "Up {$diff->d} days";
        } elseif ($diff->h > 0) {
            return "Up {$diff->h} hours";
        } elseif ($diff->i > 0) {
            return "Up {$diff->i} minutes";
        } else {
            return "Up {$diff->s} seconds";
        }
    }
}
