<?php

namespace App\Enums;

enum ContainerStatus: string
{
    case CREATED = 'created';
    case RUNNING = 'running';
    case PAUSED = 'paused';
    case STOPPED = 'stopped';
    case EXITED = 'exited';
    case DEAD = 'dead';

    public function label(): string
    {
        return match($this) {
            self::CREATED => 'Created',
            self::RUNNING => 'Up',
            self::PAUSED => 'Paused',
            self::STOPPED => 'Exited',
            self::EXITED => 'Exited',
            self::DEAD => 'Dead',
        };
    }

    public function isRunning(): bool
    {
        return $this === self::RUNNING;
    }
}
