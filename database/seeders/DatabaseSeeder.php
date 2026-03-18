<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Departments
        $adminDept = \App\Models\Department::create(['name' => 'Administração']);
        \App\Models\Department::create(['name' => 'Vendas']);
        \App\Models\Department::create(['name' => 'Arte']);
        \App\Models\Department::create(['name' => 'Produção']);
        \App\Models\Department::create(['name' => 'Gerência']);

        // Profiles (Roles)
        $adminProfile = \App\Models\Profile::create(['name' => 'Administrador']);
        \App\Models\Profile::create(['name' => 'Vendas']);
        \App\Models\Profile::create(['name' => 'Arte']);
        \App\Models\Profile::create(['name' => 'Produção']);
        \App\Models\Profile::create(['name' => 'Gerência']);

        // Master User
        \App\Models\User::factory()->create([
            'name' => 'Master User',
            'email' => 'master@sinalac.com.br',
            'password' => 'master123', // Laravel will hash this due to User model casts
            'department_id' => $adminDept->id,
            'profile_id' => $adminProfile->id,
            'active' => true,
        ]);

        // Service Types
        \App\Models\ServiceType::create(['name' => 'Banner', 'description' => 'Produção de banners de diversos tamanhos']);
        \App\Models\ServiceType::create(['name' => 'Cartão de Visita', 'description' => 'Criação e impressão de cartões de visita']);
        \App\Models\ServiceType::create(['name' => 'Panfleto', 'description' => 'Impressão de panfletos publicitários']);
    }
}
