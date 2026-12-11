<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Module;
use App\Models\Note;
use App\Models\User;
use App\Services\Moyennes;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /** Le contenu du tableau de bord dépend du rôle. */
    public function index(Request $request)
    {
        $user = $request->user();

        return match ($user->role) {
            'admin' => $this->admin(),
            'professeur' => $this->professeur($user),
            default => $this->etudiant($user),
        };
    }

    private function admin()
    {
        $classes = Classe::with(['etudiants.notes.module'])->orderBy('nom')->get()->map(function ($c) {
            $moyennes = $c->etudiants->map(fn ($e) => Moyennes::generaleDesNotes($e->notes))->filter(fn ($m) => $m !== null);

            return [
                'classe' => $c,
                'effectif' => $c->etudiants->count(),
                'moyenne' => $moyennes->isNotEmpty() ? round($moyennes->avg(), 2) : null,
                'admis' => $moyennes->filter(fn ($m) => $m >= Moyennes::SEUIL)->count(),
                'evalues' => $moyennes->count(),
            ];
        });

        return view('dashboard.admin', [
            'stats' => [
                'etudiants' => User::where('role', 'etudiant')->count(),
                'professeurs' => User::where('role', 'professeur')->count(),
                'classes' => Classe::count(),
                'modules' => Module::count(),
                'notes' => Note::count(),
                'inactifs' => User::where('actif', false)->count(),
            ],
            'classes' => $classes,
            'dernieresNotes' => Note::with(['etudiant', 'module', 'professeur'])->latest()->take(8)->get(),
        ]);
    }

    private function professeur(User $user)
    {
        $enseignements = $user->enseignements()->with(['classe.etudiants', 'module'])->get()->map(function ($e) {
            $ids = $e->classe->etudiants->pluck('id');
            $notes = Note::where('module_id', $e->module_id)->whereIn('etudiant_id', $ids)->get();

            return [
                'enseignement' => $e,
                'effectif' => $ids->count(),
                'nb_notes' => $notes->count(),
                'moyenne' => Moyennes::moyenneNotes($notes),
                'min' => $notes->min('valeur'),
                'max' => $notes->max('valeur'),
            ];
        });

        return view('dashboard.professeur', [
            'lignes' => $enseignements,
            'dernieresNotes' => Note::with(['etudiant', 'module'])->where('professeur_id', $user->id)->latest()->take(8)->get(),
        ]);
    }

    private function etudiant(User $user)
    {
        $notes = $user->notes()->with('module')->get();
        $parModule = Moyennes::parModule($notes);

        // Rang dans la classe (moyenne générale)
        $rang = null;
        $effectif = null;
        $generale = Moyennes::generale($parModule);
        if ($user->classe_id && $generale !== null) {
            $moyennes = User::where('role', 'etudiant')->where('classe_id', $user->classe_id)
                ->with('notes.module')->get()
                ->map(fn ($e) => Moyennes::generaleDesNotes($e->notes))
                ->filter(fn ($m) => $m !== null);
            $effectif = $moyennes->count();
            $rang = $moyennes->filter(fn ($m) => $m > $generale)->count() + 1;
        }

        return view('dashboard.etudiant', [
            'user' => $user,
            'parModule' => $parModule,
            'generale' => $generale,
            'rang' => $rang,
            'effectif' => $effectif,
            'dernieresNotes' => $notes->sortByDesc('date_evaluation')->take(6),
        ]);
    }
}
