<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Créer un utilisateur admin par défaut
        User::create([
            'name' => 'Admin ImmoPlus',
            'email' => 'admin@immoplus.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
            'phone' => '01 00 00 00 00',
            'bio' => 'Administrateur principal de la plateforme ImmoPlus',
        ]);

        // Créer un utilisateur client de test
        User::create([
            'name' => 'Client Test',
            'email' => 'client@test.com',
            'password' => bcrypt('password'),
            'role' => 'client',
            'phone' => '06 12 34 56 78',
            'bio' => 'Client test pour la plateforme',
        ]);

        // Lancer le seeder des propriétés
        $this->call([
            PropertySeeder::class,
        ]);
    }
}
