<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lead_stage_id')->constrained()->restrictOnDelete();
            $table->foreignId('agent_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('property_id')->nullable()->constrained()->nullOnDelete();
            // Datos del contacto
            $table->string('first_name');
            $table->string('last_name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('phone_whatsapp')->nullable();
            $table->string('document_id')->nullable()->comment('Cédula/Pasaporte');
            $table->string('nationality')->nullable();
            $table->string('occupation')->nullable();
            // Interés
            $table->enum('interest_type', ['venta', 'alquiler'])->default('venta');
            $table->enum('property_type', ['casa', 'apartamento', 'villa', 'nave', 'terreno', 'cualquiera'])->default('cualquiera');
            $table->decimal('budget_min', 15, 2)->nullable();
            $table->decimal('budget_max', 15, 2)->nullable();
            $table->string('currency', 3)->default('DOP');
            $table->string('preferred_zone')->nullable();
            // Origen
            $table->string('source')->nullable()->comment('facebook, instagram, web, referido, etc');
            $table->string('source_detail')->nullable();
            // Notas generales
            $table->text('notes')->nullable();
            $table->datetime('last_activity_at')->nullable();
            $table->datetime('closed_at')->nullable();
            $table->string('lost_reason')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id', 'lead_stage_id']);
            $table->index(['agent_id']);
            $table->index(['last_activity_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
