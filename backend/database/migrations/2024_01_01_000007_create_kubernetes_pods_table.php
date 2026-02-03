<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kubernetes_pods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cluster_id')->constrained('kubernetes_clusters')->onDelete('cascade');
            $table->foreignId('deployment_id')->nullable()->constrained('kubernetes_deployments')->onDelete('cascade');
            $table->string('name');
            $table->string('namespace')->default('default');
            $table->string('image');
            $table->enum('status', ['Pending', 'Running', 'Succeeded', 'Failed', 'CrashLoopBackOff', 'ImagePullBackOff', 'Unknown', 'Terminating'])->default('Pending');
            $table->string('ip_address', 15)->nullable();
            $table->string('node_name')->default('minikube');
            $table->integer('restart_count')->default(0);
            $table->json('labels')->nullable();
            $table->boolean('ready')->default(false);
            $table->timestamp('started_at')->nullable();
            $table->timestamps();

            $table->index(['cluster_id', 'status']);
            $table->index(['deployment_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kubernetes_pods');
    }
};
