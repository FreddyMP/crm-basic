<?php

namespace Database\Seeders;

use App\Models\Agent;
use App\Models\Company;
use App\Models\Property;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    public function run(): void
    {
        $company1 = Company::first();
        $agents = Agent::where('company_id', $company1->id)->get();

        Property::create([
            'company_id' => $company1->id,
            'agent_id' => $agents[0]->id ?? null,
            'code' => 'APT-001',
            'title' => 'Apartamento moderno en Piantini',
            'description' => 'Hermoso apartamento de 3 habitaciones con terminaciones de primera...',
            'type' => 'apartamento',
            'operation' => 'venta',
            'price' => 350000,
            'currency' => 'USD',
            'address' => 'Av. Winston Churchill',
            'city' => 'Santo Domingo',
            'sector' => 'Piantini',
            'bedrooms' => 3,
            'bathrooms' => 3.5,
            'parking_spaces' => 2,
            'area_total' => 180,
            'area_construction' => 180,
            'has_pool' => true,
            'status' => 'available',
            'featured' => true,
        ]);

        Property::create([
            'company_id' => $company1->id,
            'agent_id' => $agents[1]->id ?? null,
            'code' => 'CAS-001',
            'title' => 'Casa familiar con patio en Arroyo Hondo',
            'description' => 'Espaciosa casa ideal para familias grandes...',
            'type' => 'casa',
            'operation' => 'alquiler',
            'price' => 2500,
            'currency' => 'USD',
            'address' => 'Calle Principal',
            'city' => 'Santo Domingo',
            'sector' => 'Arroyo Hondo',
            'bedrooms' => 4,
            'bathrooms' => 4,
            'parking_spaces' => 4,
            'area_total' => 600,
            'area_construction' => 450,
            'has_garden' => true,
            'status' => 'available',
            'featured' => false,
        ]);
    }
}
