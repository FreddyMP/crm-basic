<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('whatsapp_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('name')->comment('Nombre de la línea');
            $table->string('phone_number');
            $table->string('phone_id')->nullable()->comment('Meta Phone ID');
            $table->string('waba_id')->nullable()->comment('WhatsApp Business Account ID');
            $table->string('api_token')->nullable();
            $table->enum('status', ['connected', 'disconnected', 'pending'])->default('disconnected');
            $table->datetime('last_connected_at')->nullable();
            $table->timestamps();
        });

        Schema::create('whatsapp_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lead_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('whatsapp_session_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('wa_message_id')->nullable()->comment('ID del mensaje en WhatsApp');
            $table->string('from_number');
            $table->string('to_number');
            $table->enum('direction', ['inbound', 'outbound'])->default('outbound');
            $table->string('type')->default('text')->comment('text, image, document, audio');
            $table->text('body')->nullable();
            $table->string('media_url')->nullable();
            $table->enum('status', ['sent', 'delivered', 'read', 'failed', 'received'])->default('sent');
            $table->datetime('sent_at')->nullable();
            $table->timestamps();

            $table->index(['lead_id', 'direction']);
            $table->index(['from_number']);
        });

        Schema::create('whatsapp_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('category')->comment('seguimiento, reactivacion, presentacion, etc');
            $table->text('body');
            $table->json('variables')->nullable()->comment('Variables del template ej: {nombre}, {propiedad}');
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('whatsapp_templates');
        Schema::dropIfExists('whatsapp_messages');
        Schema::dropIfExists('whatsapp_sessions');
    }
};
