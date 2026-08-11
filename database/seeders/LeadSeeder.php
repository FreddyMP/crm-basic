<?php

namespace Database\Seeders;

use App\Models\Agent;
use App\Models\Company;
use App\Models\Lead;
use App\Models\LeadStage;
use App\Models\Property;
use Illuminate\Database\Seeder;

class LeadSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::first();
        $stages = LeadStage::where('company_id', $company->id)->get();
        $agents = Agent::where('company_id', $company->id)->get();
        $properties = Property::where('company_id', $company->id)->get();

        $leads = [
            [
                'first_name' => 'Juan',
                'last_name' => 'Pérez',
                'email' => 'juan@example.com',
                'phone' => '+18091110000',
                'interest_type' => 'venta',
                'property_type' => 'apartamento',
                'source' => 'web',
                'budget_max' => 400000,
                'lead_stage_id' => $stages->where('slug', 'nuevo_lead')->first()->id,
                'agent_id' => $agents[0]->id ?? null,
                'property_id' => $properties[0]->id ?? null,
            ],
            [
                'first_name' => 'Ana',
                'last_name' => 'Gómez',
                'email' => 'ana@example.com',
                'phone' => '+18092220000',
                'interest_type' => 'alquiler',
                'property_type' => 'casa',
                'source' => 'instagram',
                'budget_max' => 3000,
                'lead_stage_id' => $stages->where('slug', 'visita_realizada')->first()->id,
                'agent_id' => $agents[1]->id ?? null,
                'property_id' => $properties[1]->id ?? null,
            ]
        ];

        foreach ($leads as $data) {
            $lead = Lead::create(array_merge($data, [
                'company_id' => $company->id,
                'currency' => 'USD',
                'last_activity_at' => now(),
            ]));
            
            $lead->logActivity('system', 'Lead creado mediante Seeder');
        }
    }
}
