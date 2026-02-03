<?php

namespace App\Services\Simulators;

use App\Enums\DeploymentStatus;
use App\Enums\PodStatus;
use App\Models\CommandHistory;
use App\Models\KubernetesCluster;
use App\Models\KubernetesDeployment;
use App\Models\KubernetesEvent;
use App\Models\KubernetesPod;
use App\Models\Simulation;
use Symfony\Component\Yaml\Yaml;
use Symfony\Component\Yaml\Exception\ParseException;

class KubernetesSimulator
{
    public function execute(Simulation $simulation, string $command, ?string $yamlContent = null): array
    {
        $startTime = microtime(true);
        $parts = $this->parseCommand($command);
        
        if (empty($parts) || $parts[0] !== 'kubectl') {
            return $this->createResponse(false, "Command not found: {$command}", $simulation, $command, $startTime);
        }

        $cluster = $this->ensureCluster($simulation);
        array_shift($parts);
        
        if (empty($parts)) {
            return $this->createResponse(false, $this->getKubectlHelp(), $simulation, $command, $startTime);
        }

        $subCommand = array_shift($parts);

        $result = match($subCommand) {
            'get' => $this->get($cluster, $parts),
            'create' => $this->create($cluster, $parts),
            'delete' => $this->delete($cluster, $parts),
            'describe' => $this->describe($cluster, $parts),
            'scale' => $this->scale($cluster, $parts),
            'apply' => $this->apply($cluster, $parts, $yamlContent),
            'logs' => $this->logs($cluster, $parts),
            'exec' => $this->exec($cluster, $parts),
            'config' => $this->config($parts),
            '--help', '-h' => ['success' => true, 'output' => $this->getKubectlHelp()],
            default => ['success' => false, 'output' => "error: unknown command \"{$subCommand}\""],
        };

        return $this->createResponse($result['success'], $result['output'], $simulation, $command, $startTime);
    }

    private function ensureCluster(Simulation $simulation): KubernetesCluster
    {
        return $simulation->kubernetesCluster ?? KubernetesCluster::create([
            'simulation_id' => $simulation->id,
            'name' => 'minikube',
            'namespace' => 'default',
        ]);
    }

    private function get(KubernetesCluster $cluster, array $args): array
    {
        if (empty($args)) {
            return ['success' => false, 'output' => 'error: Required resource not specified.'];
        }

        $resource = strtolower($args[0]);
        $name = $args[1] ?? null;
        $wide = in_array('-o', $args) && in_array('wide', $args);

        return match($resource) {
            'pods', 'pod', 'po' => $this->getPods($cluster, $name, $wide),
            'deployments', 'deployment', 'deploy' => $this->getDeployments($cluster, $name, $wide),
            'services', 'service', 'svc' => $this->getServices($cluster),
            'nodes', 'node' => $this->getNodes(),
            'events', 'event' => $this->getEvents($cluster),
            'all' => $this->getAll($cluster),
            default => ['success' => false, 'output' => "error: the server doesn't have a resource type \"{$resource}\""],
        };
    }

    private function getPods(KubernetesCluster $cluster, ?string $name, bool $wide): array
    {
        $query = $cluster->pods();
        
        if ($name) {
            $query->where('name', $name);
        }

        $pods = $query->get();

        if ($name && $pods->isEmpty()) {
            return ['success' => false, 'output' => "Error from server (NotFound): pods \"{$name}\" not found"];
        }

        if ($pods->isEmpty()) {
            return ['success' => true, 'output' => "No resources found in default namespace."];
        }

        if ($wide) {
            $lines = ["NAME                                READY   STATUS    RESTARTS   AGE     IP              NODE       NOMINATED NODE   READINESS GATES"];
            foreach ($pods as $pod) {
                $lines[] = sprintf(
                    "%-35s %-7s %-9s %-10s %-7s %-15s %-10s %-16s %s",
                    $pod->name,
                    $pod->getReadyString(),
                    $pod->status->value,
                    $pod->restart_count,
                    $pod->getAge(),
                    $pod->ip_address ?? '<none>',
                    $pod->node_name,
                    '<none>',
                    '<none>'
                );
            }
        } else {
            $lines = ["NAME                                READY   STATUS    RESTARTS   AGE"];
            foreach ($pods as $pod) {
                $lines[] = sprintf(
                    "%-35s %-7s %-9s %-10s %s",
                    $pod->name,
                    $pod->getReadyString(),
                    $pod->status->value,
                    $pod->restart_count,
                    $pod->getAge()
                );
            }
        }

        return ['success' => true, 'output' => implode("\n", $lines)];
    }

    private function getDeployments(KubernetesCluster $cluster, ?string $name, bool $wide): array
    {
        $query = $cluster->deployments();
        
        if ($name) {
            $query->where('name', $name);
        }

        $deployments = $query->get();

        if ($name && $deployments->isEmpty()) {
            return ['success' => false, 'output' => "Error from server (NotFound): deployments.apps \"{$name}\" not found"];
        }

        if ($deployments->isEmpty()) {
            return ['success' => true, 'output' => "No resources found in default namespace."];
        }

        $lines = ["NAME               READY   UP-TO-DATE   AVAILABLE   AGE"];
        foreach ($deployments as $deployment) {
            $lines[] = sprintf(
                "%-18s %-7s %-12s %-11s %s",
                $deployment->name,
                $deployment->getReadyString(),
                $deployment->replicas,
                $deployment->available_replicas,
                $this->formatAge($deployment->created_at)
            );
        }

        return ['success' => true, 'output' => implode("\n", $lines)];
    }

    private function getServices(KubernetesCluster $cluster): array
    {
        $lines = [
            "NAME         TYPE        CLUSTER-IP   EXTERNAL-IP   PORT(S)   AGE",
            "kubernetes   ClusterIP   10.96.0.1    <none>        443/TCP   " . rand(1, 30) . "d"
        ];
        return ['success' => true, 'output' => implode("\n", $lines)];
    }

    private function getNodes(): array
    {
        $lines = [
            "NAME       STATUS   ROLES           AGE   VERSION",
            "minikube   Ready    control-plane   " . rand(1, 30) . "d    v1.28.3"
        ];
        return ['success' => true, 'output' => implode("\n", $lines)];
    }

    private function getEvents(KubernetesCluster $cluster): array
    {
        $events = $cluster->events()->orderBy('created_at', 'desc')->limit(20)->get();
        
        if ($events->isEmpty()) {
            return ['success' => true, 'output' => "No events found in default namespace."];
        }

        $lines = ["LAST SEEN   TYPE      REASON      OBJECT                  MESSAGE"];
        foreach ($events as $event) {
            $lines[] = sprintf(
                "%-11s %-9s %-11s %-23s %s",
                $this->formatAge($event->last_timestamp),
                $event->type,
                $event->reason,
                strtolower($event->object_kind) . '/' . $event->object_name,
                substr($event->message, 0, 50)
            );
        }

        return ['success' => true, 'output' => implode("\n", $lines)];
    }

    private function getAll(KubernetesCluster $cluster): array
    {
        $output = [];
        
        $pods = $this->getPods($cluster, null, false);
        if ($pods['success'] && !str_contains($pods['output'], 'No resources')) {
            $output[] = $pods['output'];
        }
        
        $deployments = $this->getDeployments($cluster, null, false);
        if ($deployments['success'] && !str_contains($deployments['output'], 'No resources')) {
            $output[] = "\n" . $deployments['output'];
        }
        
        $services = $this->getServices($cluster);
        $output[] = "\n" . $services['output'];

        return ['success' => true, 'output' => implode("\n", $output)];
    }

    private function create(KubernetesCluster $cluster, array $args): array
    {
        if (empty($args)) {
            return ['success' => false, 'output' => 'error: Required resource not specified.'];
        }

        $resource = strtolower($args[0]);

        return match($resource) {
            'deployment' => $this->createDeployment($cluster, array_slice($args, 1)),
            default => ['success' => false, 'output' => "error: unknown resource type: {$resource}"],
        };
    }

    private function createDeployment(KubernetesCluster $cluster, array $args): array
    {
        $name = null;
        $image = null;

        foreach ($args as $i => $arg) {
            if (!str_starts_with($arg, '-') && !$name) {
                $name = $arg;
            } elseif (str_starts_with($arg, '--image=')) {
                $image = substr($arg, 8);
            }
        }

        if (!$name || !$image) {
            return ['success' => false, 'output' => 'error: required flag(s) "image" not set'];
        }

        $existing = $cluster->deployments()->where('name', $name)->first();
        if ($existing) {
            return ['success' => false, 'output' => "Error from server (AlreadyExists): deployments.apps \"{$name}\" already exists"];
        }

        $deployment = KubernetesDeployment::create([
            'cluster_id' => $cluster->id,
            'name' => $name,
            'namespace' => 'default',
            'image' => $image,
            'replicas' => 1,
            'available_replicas' => 0,
            'status' => DeploymentStatus::PROGRESSING,
            'labels' => ['app' => $name],
            'selector' => ['matchLabels' => ['app' => $name]],
        ]);

        $this->createPodsForDeployment($cluster, $deployment, 1);
        $this->updateDeploymentStatus($deployment);

        KubernetesEvent::createEvent(
            $cluster->id,
            'Normal',
            'ScalingReplicaSet',
            "Scaled up replica set {$name} to 1",
            'Deployment',
            $name
        );

        return ['success' => true, 'output' => "deployment.apps/{$name} created"];
    }

    private function delete(KubernetesCluster $cluster, array $args): array
    {
        if (count($args) < 2) {
            return ['success' => false, 'output' => 'error: Required resource not specified.'];
        }

        $resource = strtolower($args[0]);
        $name = $args[1];

        return match($resource) {
            'deployment', 'deploy' => $this->deleteDeployment($cluster, $name),
            'pod', 'po' => $this->deletePod($cluster, $name),
            default => ['success' => false, 'output' => "error: the server doesn't have a resource type \"{$resource}\""],
        };
    }

    private function deleteDeployment(KubernetesCluster $cluster, string $name): array
    {
        $deployment = $cluster->deployments()->where('name', $name)->first();
        
        if (!$deployment) {
            return ['success' => false, 'output' => "Error from server (NotFound): deployments.apps \"{$name}\" not found"];
        }

        $deployment->pods()->delete();
        $deployment->delete();

        return ['success' => true, 'output' => "deployment.apps \"{$name}\" deleted"];
    }

    private function deletePod(KubernetesCluster $cluster, string $name): array
    {
        $pod = $cluster->pods()->where('name', $name)->first();
        
        if (!$pod) {
            return ['success' => false, 'output' => "Error from server (NotFound): pods \"{$name}\" not found"];
        }

        $pod->update(['status' => PodStatus::TERMINATING]);
        
        if ($pod->deployment_id) {
            $deployment = $pod->deployment;
            $pod->delete();
            $this->createPodsForDeployment($cluster, $deployment, 1);
            $this->updateDeploymentStatus($deployment);
            
            KubernetesEvent::createEvent(
                $cluster->id,
                'Normal',
                'Killing',
                "Stopping container",
                'Pod',
                $name
            );
        } else {
            $pod->delete();
        }

        return ['success' => true, 'output' => "pod \"{$name}\" deleted"];
    }

    private function describe(KubernetesCluster $cluster, array $args): array
    {
        if (count($args) < 2) {
            return ['success' => false, 'output' => 'error: Required resource not specified.'];
        }

        $resource = strtolower($args[0]);
        $name = $args[1];

        return match($resource) {
            'pod', 'po' => $this->describePod($cluster, $name),
            'deployment', 'deploy' => $this->describeDeployment($cluster, $name),
            default => ['success' => false, 'output' => "error: the server doesn't have a resource type \"{$resource}\""],
        };
    }

    private function describePod(KubernetesCluster $cluster, string $name): array
    {
        $pod = $cluster->pods()->where('name', $name)->first();
        
        if (!$pod) {
            return ['success' => false, 'output' => "Error from server (NotFound): pods \"{$name}\" not found"];
        }

        $events = $cluster->events()
            ->where('object_kind', 'Pod')
            ->where('object_name', $name)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $deploymentName = $pod->deployment ? $pod->deployment->name : 'unknown';
        $readyStatus = $pod->ready ? 'True' : 'False';
        $startTime = $pod->created_at->format('D, d M Y H:i:s O');
        $statusValue = $pod->status->value;

        $output = <<<DESC
Name:             {$pod->name}
Namespace:        {$pod->namespace}
Priority:         0
Service Account:  default
Node:             {$pod->node_name}/192.168.49.2
Start Time:       {$startTime}
Labels:           app={$deploymentName}
Status:           {$statusValue}
IP:               {$pod->ip_address}
IPs:
  IP:           {$pod->ip_address}
Controlled By:    ReplicaSet/{$deploymentName}
Containers:
  {$deploymentName}:
    Container ID:   containerd://simulated
    Image:          {$pod->image}
    Image ID:       docker.io/library/{$pod->image}
    Port:           <none>
    Host Port:      <none>
    State:          {$statusValue}
    Ready:          {$readyStatus}
    Restart Count:  {$pod->restart_count}
Conditions:
  Type              Status
  Initialized       True
  Ready             {$readyStatus}
  ContainersReady   {$readyStatus}
  PodScheduled      True
Events:
DESC;

        if ($events->isNotEmpty()) {
            $output .= "\n  Type    Reason     Age   From               Message";
            $output .= "\n  ----    ------     ----  ----               -------";
            foreach ($events as $event) {
                $output .= sprintf(
                    "\n  %-7s %-10s %-5s %-18s %s",
                    $event->type,
                    $event->reason,
                    $this->formatAge($event->created_at),
                    'kubelet',
                    $event->message
                );
            }
        }

        return ['success' => true, 'output' => $output];
    }

    private function describeDeployment(KubernetesCluster $cluster, string $name): array
    {
        $deployment = $cluster->deployments()->where('name', $name)->first();
        
        if (!$deployment) {
            return ['success' => false, 'output' => "Error from server (NotFound): deployments.apps \"{$name}\" not found"];
        }

        $output = <<<DESC
Name:                   {$deployment->name}
Namespace:              {$deployment->namespace}
CreationTimestamp:      {$deployment->created_at->format('D, d M Y H:i:s O')}
Labels:                 app={$deployment->name}
Annotations:            deployment.kubernetes.io/revision: 1
Selector:               app={$deployment->name}
Replicas:               {$deployment->replicas} desired | {$deployment->available_replicas} updated | {$deployment->replicas} total | {$deployment->available_replicas} available | 0 unavailable
StrategyType:           {$deployment->strategy}
MinReadySeconds:        0
RollingUpdateStrategy:  25% max unavailable, 25% max surge
Pod Template:
  Labels:  app={$deployment->name}
  Containers:
   {$deployment->name}:
    Image:        {$deployment->image}
    Port:         <none>
    Host Port:    <none>
    Environment:  <none>
    Mounts:       <none>
  Volumes:        <none>
Conditions:
  Type           Status  Reason
  ----           ------  ------
  Available      True    MinimumReplicasAvailable
  Progressing    True    NewReplicaSetAvailable
NewReplicaSet:   {$deployment->name} ({$deployment->available_replicas}/{$deployment->replicas} replicas created)
DESC;

        return ['success' => true, 'output' => $output];
    }

    private function scale(KubernetesCluster $cluster, array $args): array
    {
        $deploymentName = null;
        $replicas = null;

        foreach ($args as $arg) {
            if (str_starts_with($arg, 'deployment/')) {
                $deploymentName = substr($arg, 11);
            } elseif (str_starts_with($arg, '--replicas=')) {
                $replicas = (int)substr($arg, 11);
            } elseif (!str_starts_with($arg, '-') && !$deploymentName) {
                $deploymentName = $arg;
            }
        }

        if (!$deploymentName) {
            return ['success' => false, 'output' => 'error: required resource not specified'];
        }

        if ($replicas === null) {
            return ['success' => false, 'output' => 'error: --replicas is required'];
        }

        $deployment = $cluster->deployments()->where('name', $deploymentName)->first();
        
        if (!$deployment) {
            return ['success' => false, 'output' => "Error from server (NotFound): deployments.apps \"{$deploymentName}\" not found"];
        }

        $currentReplicas = $deployment->replicas;
        $deployment->update(['replicas' => $replicas, 'status' => DeploymentStatus::PROGRESSING]);

        if ($replicas > $currentReplicas) {
            $this->createPodsForDeployment($cluster, $deployment, $replicas - $currentReplicas);
        } elseif ($replicas < $currentReplicas) {
            $podsToDelete = $deployment->pods()->limit($currentReplicas - $replicas)->get();
            foreach ($podsToDelete as $pod) {
                $pod->delete();
            }
        }

        $this->updateDeploymentStatus($deployment);

        KubernetesEvent::createEvent(
            $cluster->id,
            'Normal',
            'ScalingReplicaSet',
            "Scaled replica set {$deploymentName} to {$replicas}",
            'Deployment',
            $deploymentName
        );

        return ['success' => true, 'output' => "deployment.apps/{$deploymentName} scaled"];
    }

    private function apply(KubernetesCluster $cluster, array $args, ?string $yamlContent): array
    {
        $filename = null;
        foreach ($args as $i => $arg) {
            if ($arg === '-f' && isset($args[$i + 1])) {
                $filename = $args[$i + 1];
                break;
            }
        }

        if (!$yamlContent) {
            return ['success' => false, 'output' => 'error: YAML content is required for apply command'];
        }

        try {
            $manifest = Yaml::parse($yamlContent);
        } catch (ParseException $e) {
            return ['success' => false, 'output' => "error: error parsing YAML: " . $e->getMessage()];
        }

        if (!isset($manifest['kind']) || !isset($manifest['metadata']['name'])) {
            return ['success' => false, 'output' => 'error: invalid manifest: missing kind or metadata.name'];
        }

        $kind = $manifest['kind'];
        $name = $manifest['metadata']['name'];

        return match($kind) {
            'Deployment' => $this->applyDeployment($cluster, $manifest),
            'Pod' => $this->applyPod($cluster, $manifest),
            default => ['success' => false, 'output' => "error: unable to recognize \"{$kind}\""],
        };
    }

    private function applyDeployment(KubernetesCluster $cluster, array $manifest): array
    {
        $name = $manifest['metadata']['name'];
        $replicas = $manifest['spec']['replicas'] ?? 1;
        $image = $manifest['spec']['template']['spec']['containers'][0]['image'] ?? 'nginx:latest';
        $labels = $manifest['metadata']['labels'] ?? ['app' => $name];

        $existing = $cluster->deployments()->where('name', $name)->first();
        
        if ($existing) {
            $existing->update([
                'image' => $image,
                'replicas' => $replicas,
                'labels' => $labels,
            ]);
            
            $currentPods = $existing->pods()->count();
            if ($replicas > $currentPods) {
                $this->createPodsForDeployment($cluster, $existing, $replicas - $currentPods);
            } elseif ($replicas < $currentPods) {
                $existing->pods()->limit($currentPods - $replicas)->delete();
            }
            
            $this->updateDeploymentStatus($existing);
            return ['success' => true, 'output' => "deployment.apps/{$name} configured"];
        }

        $deployment = KubernetesDeployment::create([
            'cluster_id' => $cluster->id,
            'name' => $name,
            'namespace' => 'default',
            'image' => $image,
            'replicas' => $replicas,
            'available_replicas' => 0,
            'status' => DeploymentStatus::PROGRESSING,
            'labels' => $labels,
            'selector' => ['matchLabels' => ['app' => $name]],
        ]);

        $this->createPodsForDeployment($cluster, $deployment, $replicas);
        $this->updateDeploymentStatus($deployment);

        return ['success' => true, 'output' => "deployment.apps/{$name} created"];
    }

    private function applyPod(KubernetesCluster $cluster, array $manifest): array
    {
        $name = $manifest['metadata']['name'];
        $image = $manifest['spec']['containers'][0]['image'] ?? 'nginx:latest';

        $existing = $cluster->pods()->where('name', $name)->first();
        
        if ($existing) {
            return ['success' => false, 'output' => "Error from server (AlreadyExists): pods \"{$name}\" already exists"];
        }

        KubernetesPod::create([
            'cluster_id' => $cluster->id,
            'name' => $name,
            'namespace' => 'default',
            'image' => $image,
            'status' => PodStatus::RUNNING,
            'ip_address' => KubernetesPod::generateIpAddress(),
            'node_name' => 'minikube',
            'ready' => true,
            'started_at' => now(),
        ]);

        return ['success' => true, 'output' => "pod/{$name} created"];
    }

    private function logs(KubernetesCluster $cluster, array $args): array
    {
        if (empty($args)) {
            return ['success' => false, 'output' => 'error: You must specify a pod name'];
        }

        $podName = end($args);
        $pod = $cluster->pods()->where('name', $podName)->first();
        
        if (!$pod) {
            return ['success' => false, 'output' => "Error from server (NotFound): pods \"{$podName}\" not found"];
        }

        $logs = $this->generatePodLogs($pod);
        return ['success' => true, 'output' => $logs];
    }

    private function exec(KubernetesCluster $cluster, array $args): array
    {
        return ['success' => true, 'output' => 'Interactive exec is simulated. Container shell would open here.'];
    }

    private function config(array $args): array
    {
        if (empty($args)) {
            return ['success' => true, 'output' => $this->getConfigHelp()];
        }

        $subCommand = $args[0];
        
        return match($subCommand) {
            'current-context' => ['success' => true, 'output' => 'minikube'],
            'get-contexts' => ['success' => true, 'output' => "CURRENT   NAME       CLUSTER    AUTHINFO   NAMESPACE\n*         minikube   minikube   minikube   default"],
            'view' => ['success' => true, 'output' => $this->getConfigView()],
            default => ['success' => false, 'output' => "error: unknown command \"{$subCommand}\""],
        };
    }

    private function createPodsForDeployment(KubernetesCluster $cluster, KubernetesDeployment $deployment, int $count): void
    {
        for ($i = 0; $i < $count; $i++) {
            $pod = KubernetesPod::create([
                'cluster_id' => $cluster->id,
                'deployment_id' => $deployment->id,
                'name' => KubernetesPod::generatePodName($deployment->name),
                'namespace' => $deployment->namespace,
                'image' => $deployment->image,
                'status' => PodStatus::RUNNING,
                'ip_address' => KubernetesPod::generateIpAddress(),
                'node_name' => 'minikube',
                'labels' => $deployment->labels,
                'ready' => true,
                'started_at' => now(),
            ]);

            KubernetesEvent::createEvent(
                $cluster->id,
                'Normal',
                'Scheduled',
                "Successfully assigned default/{$pod->name} to minikube",
                'Pod',
                $pod->name
            );

            KubernetesEvent::createEvent(
                $cluster->id,
                'Normal',
                'Pulled',
                "Container image \"{$deployment->image}\" already present on machine",
                'Pod',
                $pod->name
            );

            KubernetesEvent::createEvent(
                $cluster->id,
                'Normal',
                'Started',
                "Started container {$deployment->name}",
                'Pod',
                $pod->name
            );
        }
    }

    private function updateDeploymentStatus(KubernetesDeployment $deployment): void
    {
        $availablePods = $deployment->pods()->where('ready', true)->count();
        $deployment->update([
            'available_replicas' => $availablePods,
            'status' => $availablePods >= $deployment->replicas ? DeploymentStatus::AVAILABLE : DeploymentStatus::PROGRESSING,
        ]);
    }

    private function generatePodLogs(KubernetesPod $pod): string
    {
        $image = explode(':', $pod->image)[0];
        $timestamp = now()->format('Y-m-d\TH:i:s.v\Z');
        
        return match($image) {
            'nginx' => "{$timestamp} Starting nginx...\n{$timestamp} nginx/1.25.3\n{$timestamp} Configuration loaded\n{$timestamp} Listening on port 80",
            'redis' => "{$timestamp} Redis 7.2.3 starting\n{$timestamp} Ready to accept connections on port 6379",
            'mysql' => "{$timestamp} MySQL Community Server starting\n{$timestamp} Ready for connections",
            default => "{$timestamp} Container started successfully\n{$timestamp} Application running",
        };
    }

    private function parseCommand(string $command): array
    {
        preg_match_all('/(?:[^\s"\']+|"[^"]*"|\'[^\']*\')+/', $command, $matches);
        return array_map(fn($m) => trim($m, '"\''), $matches[0]);
    }

    private function formatAge($date): string
    {
        if (!$date) return '0s';
        
        $diff = now()->diff($date);
        
        if ($diff->d > 0) return $diff->d . 'd';
        if ($diff->h > 0) return $diff->h . 'h';
        if ($diff->i > 0) return $diff->i . 'm';
        return $diff->s . 's';
    }

    private function getKubectlHelp(): string
    {
        return <<<HELP
kubectl controls the Kubernetes cluster manager (simulated).

Basic Commands:
  create        Create a resource from a file or stdin
  get           Display one or many resources
  delete        Delete resources
  apply         Apply a configuration to a resource by file
  scale         Set a new size for a deployment

Troubleshooting and Debugging Commands:
  describe      Show details of a specific resource
  logs          Print the logs for a container in a pod
  exec          Execute a command in a container

Settings Commands:
  config        Modify kubeconfig files

Usage:
  kubectl [command] [TYPE] [NAME] [flags]
HELP;
    }

    private function getConfigHelp(): string
    {
        return <<<HELP
Modify kubeconfig files using subcommands like "kubectl config set current-context my-context"

Available Commands:
  current-context   Display the current-context
  get-contexts      Describe one or many contexts
  view              Display merged kubeconfig settings
HELP;
    }

    private function getConfigView(): string
    {
        return <<<CONFIG
apiVersion: v1
clusters:
- cluster:
    server: https://192.168.49.2:8443
  name: minikube
contexts:
- context:
    cluster: minikube
    namespace: default
    user: minikube
  name: minikube
current-context: minikube
kind: Config
users:
- name: minikube
CONFIG;
    }

    private function createResponse(bool $success, string $output, Simulation $simulation, string $command, float $startTime): array
    {
        $executionTime = (int)((microtime(true) - $startTime) * 1000);
        
        CommandHistory::create([
            'user_id' => $simulation->user_id,
            'simulation_id' => $simulation->id,
            'command' => $command,
            'output' => $output,
            'is_successful' => $success,
            'execution_time_ms' => $executionTime,
        ]);

        return [
            'success' => $success,
            'output' => $output,
            'execution_time_ms' => $executionTime,
        ];
    }
}
