<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kubernetes_clusters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('simulation_id')->constrained()->onDelete('cascade');
            $table->string('name')->default('minikube');
            $table->string('namespace')->default('default');
            $table->string('api_version')->default('v1');
            $table->timestamps();

            $table->unique(['simulation_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kubernetes_clusters');
    }
};
