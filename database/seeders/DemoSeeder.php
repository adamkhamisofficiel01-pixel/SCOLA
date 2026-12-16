<?php

namespace Database\Seeders;

use App\Models\Classe;
use App\Models\Enseignement;
use App\Models\Module;
use App\Models\Note;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $classes = collect([['L2 Informatique', 'Licence 2'], ['L3 Informatique', 'Licence 3']])
            ->map(fn ($c) => Classe::firstOrCreate(['nom' => $c[0]], ['niveau' => $c[1]]));

        $modules = collect([
            ['MAT201', 'Mathématiques', 3], ['INF201', 'Programmation web', 4],
            ['INF202', 'Bases de données', 3], ['ANG201', 'Anglais', 1],
        ])->map(fn ($m) => Module::firstOrCreate(['code' => $m[0]], ['nom' => $m[1], 'coefficient' => $m[2]]));

        $profs = collect([
            ['Alaoui', 'Karim', 'k.alaoui'], ['Bennani', 'Sara', 's.bennani'],
        ])->map(fn ($p) => User::firstOrCreate(['username' => $p[2]], [
            'nom' => $p[0], 'prenom' => $p[1], 'email' => $p[2].'@scola.test',
            'password' => 'Prof@12345', 'role' => 'professeur',
        ]));

        // Affectations : chaque prof enseigne deux modules à chaque classe
        foreach ($classes as $classe) {
            foreach ($modules as $i => $module) {
                Enseignement::firstOrCreate([
                    'professeur_id' => $profs[$i % 2]->id,
                    'classe_id' => $classe->id,
                    'module_id' => $module->id,
                ]);
            }
        }

        // [nom, prénom, login, email, mot de passe, index de la classe]
        // 0 = GI (L2 Informatique), 1 = IDSD (L3 Informatique)
        $etudiants = [
            ['Hamit',    'Bekit',       'hamit',    'h@gmail.com',       'Hamit@12345',   0],
            ['Adam',     'Khamis',      'adam',     'adam@gmail.com',    'Adam@12345',    0],
            ['Marwa',    'Ahattouche',  'marwa',    'mar@gmail.com',     'Marwa@12345',   0],
            ['Firdaous', 'Elhazta',     'firdaous', 'fer@gmail.com',     'Firdaous@123',  0],
            ['Kamal',    'Afhim',       'kamal',    'kamal@gmail.com',   'Kamal@12345',   0],
            ['Adam',     'Elmoussaoui', 'moussaw',  'moussaw@gmail.com', 'Moussaw@12345', 1],
            ['Issa',     'Uno',         'issa',     'issa@gmail.com',    'Issa@12345',    1],
            ['You',      'Nouss',       'you',      'you@gmail.com',     'You@12345',     1],
            ['Mom',      'Mom',         'mom',      'mom@gmail.com',     'Mom@12345',     1],
            ['Hal',      'Hal',         'hal',      'hal@gmail.com',     'Hal@12345',     1],
        ];

        foreach ($etudiants as $i => [$nom, $prenom, $login, $email, $mdp, $classeIndex]) {
            $etu = User::firstOrCreate(['username' => $login], [
                'nom' => $nom, 'prenom' => $prenom, 'email' => $email,
                'password' => $mdp, 'role' => 'etudiant',
                'matricule' => 'E2026'.str_pad($i + 1, 3, '0', STR_PAD_LEFT),
                'classe_id' => $classes[$classeIndex]->id,
            ]);

            if ($etu->notes()->exists()) {
                continue;
            }
            foreach (Enseignement::where('classe_id', $etu->classe_id)->get() as $ens) {
                foreach ([['Devoir', 1], ['Examen', 2]] as $k => [$type, $coef]) {
                    Note::create([
                        'etudiant_id' => $etu->id, 'module_id' => $ens->module_id,
                        'professeur_id' => $ens->professeur_id, 'type_evaluation' => $type,
                        'valeur' => random_int(60, 190) / 10, 'coefficient' => $coef,
                        'date_evaluation' => now()->subDays(30 - $k * 12)->toDateString(),
                    ]);
                }
            }
        }
    }
}