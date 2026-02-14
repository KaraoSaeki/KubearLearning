<?php

use App\Http\Controllers\Api\ArchitectureController;
use App\Http\Controllers\Api\DockerController;
use App\Http\Controllers\Api\KubernetesController;
use App\Http\Controllers\Api\SimulationController;
use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Authentication routes (with rate limiting for security)
    Route::prefix('auth')->middleware('throttle:10,1')->group(function () {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);
        
        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/logout', [AuthController::class, 'logout']);
            Route::get('/user', [AuthController::class, 'user']);
        });
    });

    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {
        // Simulations
        Route::apiResource('simulations', SimulationController::class);

        // Docker simulation
        Route::prefix('simulations/{simulation}/docker')->group(function () {
            Route::post('/execute', [DockerController::class, 'execute']);
            Route::get('/containers', [DockerController::class, 'containers']);
        });

        // Kubernetes simulation
        Route::prefix('simulations/{simulation}/kubernetes')->group(function () {
            Route::post('/execute', [KubernetesController::class, 'execute']);
            Route::get('/pods', [KubernetesController::class, 'pods']);
            Route::get('/deployments', [KubernetesController::class, 'deployments']);
        });

        // Saved architectures
        Route::apiResource('architectures', ArchitectureController::class)->except(['update']);
        Route::post('/architectures/{architecture}/restore', [ArchitectureController::class, 'restore']);
    });
});
