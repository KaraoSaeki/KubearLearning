<?php

namespace App\Services\Simulators;

use App\Enums\ContainerStatus;
use App\Models\DockerContainer;
use App\Models\Simulation;
use App\Models\CommandHistory;
use Illuminate\Support\Str;

class DockerSimulator
{
    private array $supportedImages = [
        'nginx' => ['ports' => ['80/tcp'], 'cmd' => 'nginx -g "daemon off;"'],
        'redis' => ['ports' => ['6379/tcp'], 'cmd' => 'redis-server'],
        'mysql' => ['ports' => ['3306/tcp'], 'cmd' => 'mysqld'],
        'postgres' => ['ports' => ['5432/tcp'], 'cmd' => 'postgres'],
        'mongo' => ['ports' => ['27017/tcp'], 'cmd' => 'mongod'],
        'alpine' => ['ports' => [], 'cmd' => '/bin/sh'],
        'ubuntu' => ['ports' => [], 'cmd' => '/bin/bash'],
        'node' => ['ports' => [], 'cmd' => 'node'],
        'python' => ['ports' => [], 'cmd' => 'python3'],
        'httpd' => ['ports' => ['80/tcp'], 'cmd' => 'httpd-foreground'],
    ];

    public function execute(Simulation $simulation, string $command): array
    {
        $startTime = microtime(true);
        $parts = $this->parseCommand($command);
        
        if (empty($parts) || $parts[0] !== 'docker') {
            return $this->createResponse(false, "Command not found: {$command}", $simulation, $command, $startTime);
        }

        array_shift($parts);
        
        if (empty($parts)) {
            return $this->createResponse(false, $this->getDockerHelp(), $simulation, $command, $startTime);
        }

        $subCommand = array_shift($parts);

        $result = match($subCommand) {
            'run' => $this->run($simulation, $parts),
            'ps' => $this->ps($simulation, $parts),
            'logs' => $this->logs($simulation, $parts),
            'stop' => $this->stop($simulation, $parts),
            'rm' => $this->rm($simulation, $parts),
            'start' => $this->start($simulation, $parts),
            'images' => $this->images($simulation),
            'inspect' => $this->inspect($simulation, $parts),
            '--help', '-h' => ['success' => true, 'output' => $this->getDockerHelp()],
            default => ['success' => false, 'output' => "docker: '{$subCommand}' is not a docker command.\nSee 'docker --help'"],
        };

        return $this->createResponse($result['success'], $result['output'], $simulation, $command, $startTime);
    }

    private function run(Simulation $simulation, array $args): array
    {
        $options = $this->parseRunOptions($args);
        
        if (!$options['image']) {
            return ['success' => false, 'output' => 'docker: "docker run" requires at least 1 argument.'];
        }

        $imageName = $this->normalizeImageName($options['image']);
        $containerName = $options['name'] ?? $this->generateContainerName();
        $containerId = $this->generateContainerId();

        $imageConfig = $this->supportedImages[$this->getBaseImageName($imageName)] ?? ['ports' => [], 'cmd' => ''];

        $container = DockerContainer::create([
            'simulation_id' => $simulation->id,
            'container_id' => $containerId,
            'name' => $containerName,
            'image' => $imageName,
            'command' => $options['command'] ?? $imageConfig['cmd'],
            'status' => $options['detach'] ? ContainerStatus::RUNNING : ContainerStatus::CREATED,
            'ports' => $options['ports'] ?? $imageConfig['ports'],
            'environment' => $options['env'] ?? [],
            'logs' => $this->generateInitialLogs($imageName),
            'started_at' => $options['detach'] ? now() : null,
        ]);

        if ($options['detach']) {
            return ['success' => true, 'output' => $containerId];
        }

        return ['success' => true, 'output' => $container->logs ?? ''];
    }

    private function ps(Simulation $simulation, array $args): array
    {
        $showAll = in_array('-a', $args) || in_array('--all', $args);
        
        $query = $simulation->dockerContainers();
        
        if (!$showAll) {
            $query->where('status', ContainerStatus::RUNNING);
        }

        $containers = $query->get();

        if ($containers->isEmpty()) {
            $header = "CONTAINER ID   IMAGE   COMMAND   CREATED   STATUS   PORTS   NAMES";
            return ['success' => true, 'output' => $header];
        }

        $lines = ["CONTAINER ID   IMAGE          COMMAND                  CREATED          STATUS          PORTS                    NAMES"];
        
        foreach ($containers as $container) {
            $lines[] = sprintf(
                "%-14s %-14s %-24s %-16s %-15s %-24s %s",
                $container->getShortId(),
                Str::limit($container->image, 12),
                Str::limit('"' . ($container->command ?? '') . '"', 22),
                $this->formatCreatedTime($container->created_at),
                $container->status->label() . ' ' . $container->generateUptime(),
                $this->formatPorts($container->ports),
                $container->name
            );
        }

        return ['success' => true, 'output' => implode("\n", $lines)];
    }

    private function logs(Simulation $simulation, array $args): array
    {
        if (empty($args)) {
            return ['success' => false, 'output' => 'docker: "docker logs" requires at least 1 argument.'];
        }

        $identifier = end($args);
        $container = $this->findContainer($simulation, $identifier);

        if (!$container) {
            return ['success' => false, 'output' => "Error: No such container: {$identifier}"];
        }

        $this->appendRealisticLogs($container);

        return ['success' => true, 'output' => $container->logs ?? '(no logs)'];
    }

    private function stop(Simulation $simulation, array $args): array
    {
        if (empty($args)) {
            return ['success' => false, 'output' => 'docker: "docker stop" requires at least 1 argument.'];
        }

        $results = [];
        foreach ($args as $identifier) {
            if (str_starts_with($identifier, '-')) continue;
            
            $container = $this->findContainer($simulation, $identifier);
            
            if (!$container) {
                $results[] = "Error: No such container: {$identifier}";
                continue;
            }

            $container->update([
                'status' => ContainerStatus::EXITED,
                'finished_at' => now(),
                'exit_code' => 0,
            ]);
            
            $container->appendLog("Container stopped gracefully");
            $results[] = $container->getShortId();
        }

        return ['success' => true, 'output' => implode("\n", $results)];
    }

    private function start(Simulation $simulation, array $args): array
    {
        if (empty($args)) {
            return ['success' => false, 'output' => 'docker: "docker start" requires at least 1 argument.'];
        }

        $results = [];
        foreach ($args as $identifier) {
            if (str_starts_with($identifier, '-')) continue;
            
            $container = $this->findContainer($simulation, $identifier);
            
            if (!$container) {
                $results[] = "Error: No such container: {$identifier}";
                continue;
            }

            $container->update([
                'status' => ContainerStatus::RUNNING,
                'started_at' => now(),
                'finished_at' => null,
            ]);
            
            $container->appendLog("Container started");
            $results[] = $container->getShortId();
        }

        return ['success' => true, 'output' => implode("\n", $results)];
    }

    private function rm(Simulation $simulation, array $args): array
    {
        if (empty($args)) {
            return ['success' => false, 'output' => 'docker: "docker rm" requires at least 1 argument.'];
        }

        $force = in_array('-f', $args) || in_array('--force', $args);
        $results = [];

        foreach ($args as $identifier) {
            if (str_starts_with($identifier, '-')) continue;
            
            $container = $this->findContainer($simulation, $identifier);
            
            if (!$container) {
                $results[] = "Error: No such container: {$identifier}";
                continue;
            }

            if ($container->isRunning() && !$force) {
                $results[] = "Error: You cannot remove a running container {$container->getShortId()}. Stop the container before removing or force remove";
                continue;
            }

            $shortId = $container->getShortId();
            $container->delete();
            $results[] = $shortId;
        }

        return ['success' => true, 'output' => implode("\n", $results)];
    }

    private function images(Simulation $simulation): array
    {
        $lines = ["REPOSITORY   TAG       IMAGE ID       CREATED        SIZE"];
        
        foreach ($this->supportedImages as $image => $config) {
            $lines[] = sprintf(
                "%-12s %-9s %-14s %-14s %s",
                $image,
                'latest',
                substr(md5($image), 0, 12),
                rand(1, 12) . ' months ago',
                rand(5, 500) . 'MB'
            );
        }

        return ['success' => true, 'output' => implode("\n", $lines)];
    }

    private function inspect(Simulation $simulation, array $args): array
    {
        if (empty($args)) {
            return ['success' => false, 'output' => 'docker: "docker inspect" requires at least 1 argument.'];
        }

        $identifier = end($args);
        $container = $this->findContainer($simulation, $identifier);

        if (!$container) {
            return ['success' => false, 'output' => "Error: No such container: {$identifier}"];
        }

        $inspectData = [
            'Id' => $container->container_id,
            'Created' => $container->created_at->toIso8601String(),
            'Name' => '/' . $container->name,
            'State' => [
                'Status' => $container->status->value,
                'Running' => $container->isRunning(),
                'Paused' => $container->status === ContainerStatus::PAUSED,
                'ExitCode' => $container->exit_code ?? 0,
                'StartedAt' => $container->started_at?->toIso8601String(),
                'FinishedAt' => $container->finished_at?->toIso8601String(),
            ],
            'Image' => $container->image,
            'Config' => [
                'Cmd' => [$container->command],
                'Env' => $container->environment ?? [],
            ],
            'NetworkSettings' => [
                'IPAddress' => '172.17.0.' . rand(2, 254),
                'Ports' => $container->ports,
            ],
        ];

        return ['success' => true, 'output' => json_encode([$inspectData], JSON_PRETTY_PRINT)];
    }

    private function findContainer(Simulation $simulation, string $identifier): ?DockerContainer
    {
        return $simulation->dockerContainers()
            ->where(function ($query) use ($identifier) {
                $query->where('container_id', 'like', $identifier . '%')
                    ->orWhere('name', $identifier);
            })
            ->first();
    }

    private function parseCommand(string $command): array
    {
        preg_match_all('/(?:[^\s"\']+|"[^"]*"|\'[^\']*\')+/', $command, $matches);
        return array_map(fn($m) => trim($m, '"\''), $matches[0]);
    }

    private function parseRunOptions(array $args): array
    {
        $options = [
            'image' => null,
            'name' => null,
            'detach' => false,
            'ports' => [],
            'env' => [],
            'command' => null,
        ];

        $i = 0;
        while ($i < count($args)) {
            $arg = $args[$i];
            
            if ($arg === '-d' || $arg === '--detach') {
                $options['detach'] = true;
            } elseif ($arg === '--name' && isset($args[$i + 1])) {
                $options['name'] = $args[++$i];
            } elseif (str_starts_with($arg, '--name=')) {
                $options['name'] = substr($arg, 7);
            } elseif ($arg === '-p' && isset($args[$i + 1])) {
                $options['ports'][] = $args[++$i];
            } elseif ($arg === '-e' && isset($args[$i + 1])) {
                $options['env'][] = $args[++$i];
            } elseif (!str_starts_with($arg, '-') && !$options['image']) {
                $options['image'] = $arg;
            } elseif (!str_starts_with($arg, '-') && $options['image']) {
                $options['command'] = $arg;
            }
            $i++;
        }

        return $options;
    }

    private function generateContainerId(): string
    {
        return bin2hex(random_bytes(32));
    }

    private function generateContainerName(): string
    {
        $adjectives = ['happy', 'clever', 'brave', 'calm', 'eager', 'fancy', 'gentle', 'kind', 'lively', 'nice'];
        $nouns = ['newton', 'darwin', 'curie', 'einstein', 'tesla', 'turing', 'lovelace', 'hopper', 'torvalds', 'ritchie'];
        
        return $adjectives[array_rand($adjectives)] . '_' . $nouns[array_rand($nouns)];
    }

    private function normalizeImageName(string $image): string
    {
        if (!str_contains($image, ':')) {
            return $image . ':latest';
        }
        return $image;
    }

    private function getBaseImageName(string $image): string
    {
        return explode(':', $image)[0];
    }

    private function generateInitialLogs(string $image): string
    {
        $baseName = $this->getBaseImageName($image);
        $timestamp = now()->format('Y-m-d H:i:s');
        
        $logs = match($baseName) {
            'nginx' => "[{$timestamp}] Starting nginx...\n[{$timestamp}] nginx/1.25.3\n[{$timestamp}] Configuration loaded successfully",
            'redis' => "[{$timestamp}] Redis 7.2.3 starting\n[{$timestamp}] Server initialized\n[{$timestamp}] Ready to accept connections on port 6379",
            'mysql' => "[{$timestamp}] MySQL Community Server 8.0.35 starting\n[{$timestamp}] InnoDB initialization complete\n[{$timestamp}] Ready for connections",
            'postgres' => "[{$timestamp}] PostgreSQL 16.1 starting\n[{$timestamp}] database system is ready to accept connections",
            'mongo' => "[{$timestamp}] MongoDB 7.0.4 starting\n[{$timestamp}] Waiting for connections on port 27017",
            default => "[{$timestamp}] Container started\n[{$timestamp}] Process running",
        };
        
        return $logs;
    }

    private function appendRealisticLogs(DockerContainer $container): void
    {
        if (!$container->isRunning()) return;
        
        $baseName = $this->getBaseImageName($container->image);
        $timestamp = now()->format('Y-m-d H:i:s');
        
        $newLog = match($baseName) {
            'nginx' => "[{$timestamp}] 172.17.0.1 - - \"GET / HTTP/1.1\" 200 612",
            'redis' => "[{$timestamp}] DB 0: 1 keys (0 volatile)",
            'mysql' => "[{$timestamp}] [Note] [MY-000000] Ready for connections",
            default => "[{$timestamp}] Process healthy",
        };
        
        $container->appendLog($newLog);
    }

    private function formatCreatedTime($createdAt): string
    {
        $diff = now()->diff($createdAt);
        
        if ($diff->d > 0) return $diff->d . ' days ago';
        if ($diff->h > 0) return $diff->h . ' hours ago';
        if ($diff->i > 0) return $diff->i . ' minutes ago';
        return 'seconds ago';
    }

    private function formatPorts(?array $ports): string
    {
        if (empty($ports)) return '';
        return implode(', ', array_map(fn($p) => "0.0.0.0:{$p}", $ports));
    }

    private function getDockerHelp(): string
    {
        return <<<HELP
Usage:  docker [OPTIONS] COMMAND

A simulated Docker CLI for educational purposes

Commands:
  run         Create and run a new container
  ps          List containers
  logs        Fetch the logs of a container
  stop        Stop one or more running containers
  start       Start one or more stopped containers
  rm          Remove one or more containers
  images      List images
  inspect     Return low-level information on Docker objects

Run 'docker COMMAND --help' for more information on a command.
HELP;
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
