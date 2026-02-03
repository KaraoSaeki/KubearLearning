<?php

namespace App\Models;

use App\Enums\SimulationType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SavedArchitecture extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'simulation_id',
        'name',
        'description',
        'type',
        'snapshot_data',
    ];

    protected function casts(): array
    {
        return [
            'type' => SimulationType::class,
            'snapshot_data' => 'array',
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
