<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Crée le compte administrateur initial (à modifier dès la première connexion). */
    public function run(): void
    {
        User::updateOrCreate(['username' => 'admin'], [
            'nom' => 'Direction',
            'prenom' => 'Scolarité',
            'email' => 'admin@scola.test',
            'password' => 'Admin@12345',
            'role' => 'admin',
            'actif' => true,
        ]);

        // Données de démonstration (supprimez cette ligne en production)
        $this->call(DemoSeeder::class);
    }
}
