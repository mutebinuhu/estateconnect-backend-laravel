<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
        $table->id();

        $table->foreignId('client_id')
            ->constrained('clients')
            ->restrictOnDelete();

        $table->foreignId('property_id')
            ->nullable()
            ->constrained('properties')
            ->nullOnDelete();

        $table->foreignId('agent_id')
            ->nullable()
            ->constrained('agents')
            ->nullOnDelete();

        $table->string('source', 50)->default('manual');
        $table->string('external_lead_id', 100)->nullable();
        $table->text('message')->nullable();
        $table->string('status', 30)->default('new');

        $table->timestamps();

        $table->unique(['source', 'external_lead_id']);
        $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
