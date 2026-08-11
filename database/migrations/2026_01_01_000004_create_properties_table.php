<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('agent_id')->nullable()->constrained()->nullOnDelete();
            $table->string('code')->nullable()->comment('Código interno');
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('type', ['casa', 'apartamento', 'villa', 'nave', 'terreno']);
            $table->enum('operation', ['venta', 'alquiler', 'venta_alquiler']);
            $table->decimal('price', 15, 2)->nullable();
            $table->decimal('rent_price', 15, 2)->nullable();
            $table->string('currency', 3)->default('DOP');
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('sector')->nullable();
            $table->string('province')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            // Características
            $table->decimal('area_total', 10, 2)->nullable()->comment('m²');
            $table->decimal('area_construction', 10, 2)->nullable()->comment('m² construidos');
            $table->tinyInteger('bedrooms')->nullable();
            $table->tinyInteger('bathrooms')->nullable();
            $table->tinyInteger('parking_spaces')->nullable();
            $table->tinyInteger('floors')->nullable();
            $table->boolean('has_pool')->default(false);
            $table->boolean('has_garden')->default(false);
            $table->boolean('has_terrace')->default(false);
            $table->boolean('furnished')->default(false);
            $table->json('amenities')->nullable();
            $table->json('images')->nullable();
            $table->enum('status', ['available', 'reserved', 'sold', 'rented', 'inactive'])->default('available');
            $table->boolean('featured')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
