<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('command_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('simulation_id')->constrained()->onDelete('cascade');
            $table->text('command');
            $table->longText('output')->nullable();
            $table->boolean('is_successful')->default(true);
            $table->integer('execution_time_ms')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'simulation_id']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('command_histories');
    }
};
