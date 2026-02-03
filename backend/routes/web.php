<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'name' => 'KuberLearning API',
        'version' => '1.0.0',
        'documentation' => '/api/v1',
    ]);
});

Route::get('/health', function () {
    return response()->json(['status' => 'healthy']);
});
