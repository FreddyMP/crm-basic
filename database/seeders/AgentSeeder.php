<?php

namespace Database\Seeders;

use App\Models\Agent;
use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;

class AgentSeeder extends Seeder
{
    public function run(): void
    {
        $company1 = Company::first();
        
        $carlos = User::where('email', 'carlos@inmopremium.com')->first();
        $maria = User::where('email', 'maria@inmopremium.com')->first();

        Agent::create([
            'company_id' => $company1->id,
            'user_id' => $carlos->id,
            'name' => 'Carlos Vendedor',
            'email' => 'carlos@inmopremium.com',
            'phone' => '+18095551234',
            'phone_whatsapp' => '+18095551234',
            'commission_rate' => 3.5,
            'bio' => 'Especialista en propiedades comerciales y terrenos.',
            'active' => true,
        ]);

        Agent::create([
            'company_id' => $company1->id,
            'user_id' => $maria->id,
            'name' => 'María Asesora',
            'email' => 'maria@inmopremium.com',
            'phone' => '+18095559876',
            'phone_whatsapp' => '+18095559876',
            'commission_rate' => 4.0,
            'bio' => 'Experta en apartamentos y villas de lujo.',
            'active' => true,
        ]);
    }
}
