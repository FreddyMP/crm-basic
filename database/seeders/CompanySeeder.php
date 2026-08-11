<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\LeadStage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        $companies = [
            [
                'name' => 'Inmobiliaria Premium',
                'email' => 'contacto@inmopremium.com',
                'phone' => '+18091112222',
            ],
            [
                'name' => 'Bienes Raíces del Sol',
                'email' => 'info@bienesdelsol.com',
                'phone' => '+18093334444',
            ]
        ];

        foreach ($companies as $data) {
            $company = Company::create([
                'name' => $data['name'],
                'slug' => Str::slug($data['name']) . '-' . Str::random(4),
                'email' => $data['email'],
                'phone' => $data['phone'],
                'active' => true,
                'plan' => 'professional',
            ]);

            // Create default stages for this company
            foreach (LeadStage::$defaults as $stage) {
                LeadStage::create(array_merge($stage, ['company_id' => $company->id]));
            }
        }
    }
}
