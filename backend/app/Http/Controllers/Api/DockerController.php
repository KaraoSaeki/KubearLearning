<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Simulation;
use App\Services\Simulators\DockerSimulator;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DockerController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        private DockerSimulator $simulator
    ) {}

    public function execute(Request $request, Simulation $simulation): JsonResponse
    {
        $this->authorize('execute', $simulation);

        $request->validate([
            'command' => 'required|string|max:1000',
        ]);

        $result = $this->simulator->execute($simulation, $request->command);

        return response()->json($result);
    }

    public function containers(Request $request, Simulation $simulation): JsonResponse
    {
        $this->authorize('view', $simulation);

        $containers = $simulation->dockerContainers()->get();

        return response()->json([
            'containers' => $containers,
        ]);
    }
}
