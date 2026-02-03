<?php

namespace App\Enums;

enum SimulationType: string
{
    case DOCKER = 'docker';
    case KUBERNETES = 'kubernetes';

    public function label(): string
    {
        return match($this) {
            self::DOCKER => 'Docker',
            self::KUBERNETES => 'Kubernetes',
        };
    }
}
