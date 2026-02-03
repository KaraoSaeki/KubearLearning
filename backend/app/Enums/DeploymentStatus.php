<?php

namespace App\Enums;

enum DeploymentStatus: string
{
    case AVAILABLE = 'Available';
    case PROGRESSING = 'Progressing';
    case REPLICA_FAILURE = 'ReplicaFailure';

    public function isHealthy(): bool
    {
        return $this === self::AVAILABLE;
    }
}
