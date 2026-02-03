<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SavedArchitecture;
use App\Models\Simulation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ArchitectureController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $architectures = $request->user()
            ->savedArchitectures()
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'architectures' => $architectures,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'simulation_id' => 'required|exists:simulations,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        $simulation = Simulation::findOrFail($request->simulation_id);

        if ($simulation->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $snapshotData = $this->createSnapshot($simulation);

        $architecture = SavedArchitecture::create([
            'user_id' => $request->user()->id,
            'simulation_id' => $simulation->id,
            'name' => $request->name,
            'description' => $request->description,
            'type' => $simulation->type,
            'snapshot_data' => $snapshotData,
        ]);

        return response()->json([
            'message' => 'Architecture saved successfully',
            'architecture' => $architecture,
        ], 201);
    }

    public function show(Request $request, SavedArchitecture $architecture): JsonResponse
    {
        if ($architecture->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'architecture' => $architecture,
        ]);
    }

    public function restore(Request $request, SavedArchitecture $architecture): JsonResponse
    {
        if ($architecture->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $simulation = $request->user()->simulations()->create([
            'name' => $architecture->name . ' (Restored)',
            'description' => 'Restored from saved architecture: ' . $architecture->name,
            'type' => $architecture->type,
        ]);

        $this->restoreSnapshot($simulation, $architecture->snapshot_data);

        $simulation->load([
            'dockerContainers',
            'kubernetesCluster.deployments',
            'kubernetesCluster.pods',
        ]);

        return response()->json([
            'message' => 'Architecture restored successfully',
            'simulation' => $simulation,
        ], 201);
    }

    public function destroy(Request $request, SavedArchitecture $architecture): JsonResponse
    {
        if ($architecture->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $architecture->delete();

        return response()->json([
            'message' => 'Architecture deleted successfully',
        ]);
    }

    private function createSnapshot(Simulation $simulation): array
    {
        $snapshot = [
            'type' => $simulation->type->value,
            'created_at' => now()->toIso8601String(),
        ];

        if ($simulation->isDocker()) {
            $snapshot['containers'] = $simulation->dockerContainers->map(function ($container) {
                return [
                    'name' => $container->name,
                    'image' => $container->image,
                    'command' => $container->command,
                    'status' => $container->status->value,
                    'ports' => $container->ports,
                    'environment' => $container->environment,
                ];
            })->toArray();
        } else {
            $cluster = $simulation->kubernetesCluster;
            if ($cluster) {
                $snapshot['cluster'] = [
                    'name' => $cluster->name,
                    'namespace' => $cluster->namespace,
                ];
                $snapshot['deployments'] = $cluster->deployments->map(function ($deployment) {
                    return [
                        'name' => $deployment->name,
                        'image' => $deployment->image,
                        'replicas' => $deployment->replicas,
                        'labels' => $deployment->labels,
                    ];
                })->toArray();
            }
        }

        return $snapshot;
    }

    private function restoreSnapshot(Simulation $simulation, array $snapshot): void
    {
        if ($simulation->isDocker() && isset($snapshot['containers'])) {
            foreach ($snapshot['containers'] as $containerData) {
                $simulation->dockerContainers()->create([
                    'container_id' => bin2hex(random_bytes(32)),
                    'name' => $containerData['name'],
                    'image' => $containerData['image'],
                    'command' => $containerData['command'] ?? null,
                    'status' => $containerData['status'],
                    'ports' => $containerData['ports'] ?? [],
                    'environment' => $containerData['environment'] ?? [],
                    'started_at' => now(),
                ]);
            }
        } elseif ($simulation->isKubernetes()) {
            $cluster = $simulation->kubernetesCluster()->create([
                'name' => $snapshot['cluster']['name'] ?? 'minikube',
                'namespace' => $snapshot['cluster']['namespace'] ?? 'default',
            ]);

            if (isset($snapshot['deployments'])) {
                foreach ($snapshot['deployments'] as $deploymentData) {
                    $deployment = $cluster->deployments()->create([
                        'name' => $deploymentData['name'],
                        'image' => $deploymentData['image'],
                        'replicas' => $deploymentData['replicas'],
                        'available_replicas' => $deploymentData['replicas'],
                        'status' => 'Available',
                        'labels' => $deploymentData['labels'] ?? [],
                    ]);

                    for ($i = 0; $i < $deploymentData['replicas']; $i++) {
                        $cluster->pods()->create([
                            'deployment_id' => $deployment->id,
                            'name' => $deploymentData['name'] . '-' . substr(md5(uniqid()), 0, 5) . '-' . substr(md5(rand()), 0, 5),
                            'image' => $deploymentData['image'],
                            'status' => 'Running',
                            'ip_address' => '10.244.' . rand(0, 255) . '.' . rand(1, 254),
                            'node_name' => 'minikube',
                            'ready' => true,
                            'started_at' => now(),
                        ]);
                    }
                }
            }
        }
    }
}
