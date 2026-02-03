<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Simulation;
use App\Services\Simulators\DockerSimulator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DockerController extends Controller
{
    public function __construct(
        private DockerSimulator $simulator
    ) {}

    public function execute(Request $request, Simulation $simulation): JsonResponse
    {
        if ($simulation->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'command' => 'required|string|max:1000',
        ]);

        $result = $this->simulator->execute($simulation, $request->command);

        return response()->json($result);
    }

    public function containers(Request $request, Simulation $simulation): JsonResponse
    {
        if ($simulation->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $containers = $simulation->dockerContainers()->get();

        return response()->json([
            'containers' => $containers,
        ]);
    }
}
