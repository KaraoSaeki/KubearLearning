<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('docker_containers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('simulation_id')->constrained()->onDelete('cascade');
            $table->string('container_id', 64)->unique();
            $table->string('name');
            $table->string('image');
            $table->string('command')->nullable();
            $table->enum('status', ['created', 'running', 'paused', 'stopped', 'exited', 'dead'])->default('created');
            $table->json('ports')->nullable();
            $table->json('environment')->nullable();
            $table->longText('logs')->nullable();
            $table->integer('exit_code')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();

            $table->index(['simulation_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('docker_containers');
    }
};
