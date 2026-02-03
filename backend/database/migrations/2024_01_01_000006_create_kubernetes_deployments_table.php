<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kubernetes_deployments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cluster_id')->constrained('kubernetes_clusters')->onDelete('cascade');
            $table->string('name');
            $table->string('namespace')->default('default');
            $table->string('image');
            $table->integer('replicas')->default(1);
            $table->integer('available_replicas')->default(0);
            $table->enum('status', ['Available', 'Progressing', 'ReplicaFailure'])->default('Progressing');
            $table->json('labels')->nullable();
            $table->json('selector')->nullable();
            $table->string('strategy')->default('RollingUpdate');
            $table->timestamps();

            $table->unique(['cluster_id', 'name', 'namespace']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kubernetes_deployments');
    }
};
