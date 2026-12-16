<?php

namespace Database\Seeders;

use App\Models\Classe;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class EtudiantsSeeder extends Seeder
{
    public function run(): void
    {
        $gi   = Classe::firstOrCreate(['nom' => 'GI'],   ['niveau' => '1ère année']);
        $idsd = Classe::firstOrCreate(['nom' => 'IDSD'], ['niveau' => '1ère année']);

        // [nom, prénom, login, email, mot de passe, classe]
        $etudiants = [
            ['Hamit',    'Bekit',       'hamit',    'h@gmail.com',       'Hamit@12345',   $gi],
            ['Adam',     'Khamis',      'adam',     'adam@gmail.com',    'Adam@12345',    $gi],
            ['Marwa',    'Ahattouche',  'marwa',    'mar@gmail.com',     'Marwa@12345',   $gi],
            ['Ferdaouss', 'Elhazta',     'firdaous', 'fer@gmail.com',     'Firdaous@123',  $gi],
            ['Kamal',    'Afhim',       'kamal',    'kamal@gmail.com',   'Kamal@12345',   $gi],
            ['Adam',     'Elmoussaoui', 'moussaw',  'moussaw@gmail.com', 'Moussaw@12345', $idsd],
            ['Issa',     'Uno',         'issa',     'issa@gmail.com',    'Issa@12345',    $idsd],
            ['You',      'Nouss',       'you',      'you@gmail.com',     'You@12345',     $idsd],
            ['Mom',      'Mom',         'mom',      'mom@gmail.com',     'Mom@12345',     $idsd],
            ['Hal',      'Hal',         'hal',      'hal@gmail.com',     'Hal@12345',     $idsd],
        ];

        foreach ($etudiants as $i => [$nom, $prenom, $login, $email, $mdp, $classe]) {
            User::updateOrCreate(
                ['username' => $login],
                [
                    'nom'       => $nom,
                    'prenom'    => $prenom,
                    'email'     => $email,
                    'password'  => Hash::make($mdp),
                    'role'      => 'etudiant',
                    'actif'     => true,
                    'matricule' => 'ETU' . str_pad($i + 1, 3, '0', STR_PAD_LEFT),
                    'classe_id' => $classe->id,
                ]
            );
        }
    }
}