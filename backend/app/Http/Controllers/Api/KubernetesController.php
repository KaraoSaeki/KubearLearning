<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Simulation;
use App\Services\Simulators\KubernetesSimulator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class KubernetesController extends Controller
{
    public function __construct(
        private KubernetesSimulator $simulator
    ) {}

    public function execute(Request $request, Simulation $simulation): JsonResponse
    {
        if ($simulation->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'command' => 'required|string|max:2000',
            'yaml' => 'nullable|string|max:10000',
        ]);

        $result = $this->simulator->execute(
            $simulation,
            $request->command,
            $request->yaml
        );

        return response()->json($result);
    }

    public function pods(Request $request, Simulation $simulation): JsonResponse
    {
        if ($simulation->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $cluster = $simulation->kubernetesCluster;
        $pods = $cluster ? $cluster->pods()->with('deployment')->get() : [];

        return response()->json([
            'pods' => $pods,
        ]);
    }

    public function deployments(Request $request, Simulation $simulation): JsonResponse
    {
        if ($simulation->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $cluster = $simulation->kubernetesCluster;
        $deployments = $cluster ? $cluster->deployments()->with('pods')->get() : [];

        return response()->json([
            'deployments' => $deployments,
        ]);
    }
}
