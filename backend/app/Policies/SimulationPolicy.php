<?php

namespace App\Policies;

use App\Models\Simulation;
use App\Models\User;

class SimulationPolicy
{
    /**
     * Determine if the user can view the simulation.
     */
    public function view(User $user, Simulation $simulation): bool
    {
        return $simulation->user_id === $user->id;
    }

    /**
     * Determine if the user can update the simulation.
     */
    public function update(User $user, Simulation $simulation): bool
    {
        return $simulation->user_id === $user->id;
    }

    /**
     * Determine if the user can delete the simulation.
     */
    public function delete(User $user, Simulation $simulation): bool
    {
        return $simulation->user_id === $user->id;
    }

    /**
     * Determine if the user can execute commands in the simulation.
     */
    public function execute(User $user, Simulation $simulation): bool
    {
        return $simulation->user_id === $user->id;
    }
}
