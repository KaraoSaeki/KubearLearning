<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Simulation\CreateSimulationRequest;
use App\Models\Simulation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SimulationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $simulations = $request->user()
            ->simulations()
            ->with(['dockerContainers', 'kubernetesCluster.deployments', 'kubernetesCluster.pods'])
            ->orderBy('updated_at', 'desc')
            ->get();

        return response()->json([
            'simulations' => $simulations,
        ]);
    }

    public function store(CreateSimulationRequest $request): JsonResponse
    {
        $simulation = $request->user()->simulations()->create([
            'name' => $request->name,
            'description' => $request->description,
            'type' => $request->type,
        ]);

        return response()->json([
            'message' => 'Simulation created successfully',
            'simulation' => $simulation,
        ], 201);
    }

    public function show(Request $request, Simulation $simulation): JsonResponse
    {
        if ($simulation->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $simulation->load([
            'dockerContainers',
            'kubernetesCluster.deployments',
            'kubernetesCluster.pods',
            'commandHistories' => fn($q) => $q->latest()->limit(50),
        ]);

        return response()->json([
            'simulation' => $simulation,
        ]);
    }

    public function update(Request $request, Simulation $simulation): JsonResponse
    {
        if ($simulation->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $simulation->update($request->only(['name', 'description', 'is_active']));

        return response()->json([
            'message' => 'Simulation updated successfully',
            'simulation' => $simulation,
        ]);
    }

    public function destroy(Request $request, Simulation $simulation): JsonResponse
    {
        if ($simulation->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $simulation->delete();

        return response()->json([
            'message' => 'Simulation deleted successfully',
        ]);
    }
}
