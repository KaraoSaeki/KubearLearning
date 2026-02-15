<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\Simulators\DockerSimulator;
use App\Services\Simulators\KubernetesSimulator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(DockerSimulator::class, function ($app) {
            return new DockerSimulator();
        });

        $this->app->singleton(KubernetesSimulator::class, function ($app) {
            return new KubernetesSimulator();
        });
    }

    public function boot(): void
    {
        // Register policies
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Simulation::class, \App\Policies\SimulationPolicy::class);
    }
}
