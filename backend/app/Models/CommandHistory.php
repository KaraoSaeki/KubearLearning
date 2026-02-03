<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommandHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'simulation_id',
        'command',
        'output',
        'is_successful',
        'execution_time_ms',
    ];

    protected function casts(): array
    {
        return [
            'is_successful' => 'boolean',
            'execution_time_ms' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function simulation(): BelongsTo
    {
        return $this->belongsTo(Simulation::class);
    }
}
