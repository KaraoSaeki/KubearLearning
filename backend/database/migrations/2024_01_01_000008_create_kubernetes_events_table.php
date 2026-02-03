<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kubernetes_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cluster_id')->constrained('kubernetes_clusters')->onDelete('cascade');
            $table->enum('type', ['Normal', 'Warning'])->default('Normal');
            $table->string('reason');
            $table->text('message');
            $table->string('object_kind');
            $table->string('object_name');
            $table->string('namespace')->default('default');
            $table->integer('count')->default(1);
            $table->timestamp('first_timestamp')->nullable();
            $table->timestamp('last_timestamp')->nullable();
            $table->timestamps();

            $table->index(['cluster_id', 'object_kind', 'object_name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kubernetes_events');
    }
};
