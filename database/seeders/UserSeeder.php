<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $company1 = Company::first();
        $company2 = Company::skip(1)->first();

        // Admin empresa 1
        $admin1 = User::create([
            'company_id' => $company1->id,
            'name' => 'Admin Premium',
            'email' => 'admin@inmopremium.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
        $admin1->assignRole('admin');

        // Agentes empresa 1
        $agente1 = User::create([
            'company_id' => $company1->id,
            'name' => 'Carlos Vendedor',
            'email' => 'carlos@inmopremium.com',
            'password' => Hash::make('password'),
            'role' => 'agent',
        ]);
        $agente1->assignRole('agent');

        $agente2 = User::create([
            'company_id' => $company1->id,
            'name' => 'María Asesora',
            'email' => 'maria@inmopremium.com',
            'password' => Hash::make('password'),
            'role' => 'agent',
        ]);
        $agente2->assignRole('agent');

        // Admin empresa 2
        $admin2 = User::create([
            'company_id' => $company2->id,
            'name' => 'Admin Sol',
            'email' => 'admin@bienesdelsol.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
        $admin2->assignRole('admin');
    }
}
