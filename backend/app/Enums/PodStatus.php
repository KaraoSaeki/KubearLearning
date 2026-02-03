<?php

namespace App\Enums;

enum PodStatus: string
{
    case PENDING = 'Pending';
    case RUNNING = 'Running';
    case SUCCEEDED = 'Succeeded';
    case FAILED = 'Failed';
    case CRASH_LOOP_BACKOFF = 'CrashLoopBackOff';
    case IMAGE_PULL_BACKOFF = 'ImagePullBackOff';
    case UNKNOWN = 'Unknown';
    case TERMINATING = 'Terminating';

    public function isHealthy(): bool
    {
        return in_array($this, [self::RUNNING, self::SUCCEEDED]);
    }

    public function isError(): bool
    {
        return in_array($this, [self::FAILED, self::CRASH_LOOP_BACKOFF, self::IMAGE_PULL_BACKOFF]);
    }
}
