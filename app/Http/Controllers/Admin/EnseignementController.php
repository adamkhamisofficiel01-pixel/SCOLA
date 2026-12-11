<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classe;
use App\Models\Enseignement;
use App\Models\Module;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Affectation « professeur ↔ classe ↔ module » : détermine les notes qu'un professeur peut saisir. */
class EnseignementController extends Controller
{
    public function index()
    {
        return view('admin.enseignements.index', [
            'enseignements' => Enseignement::with(['professeur', 'classe', 'module'])->get()
                ->sortBy(fn ($e) => $e->professeur->nom.$e->classe->nom)->values(),
            'professeurs' => User::where('role', 'professeur')->where('actif', true)->orderBy('nom')->get(),
            'classes' => Classe::orderBy('nom')->get(),
            'modules' => Module::orderBy('nom')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'professeur_id' => ['required', Rule::exists('users', 'id')->where('role', 'professeur')],
            'classe_id' => ['required', 'exists:classes,id'],
            'module_id' => ['required', 'exists:modules,id'],
        ]);

        Enseignement::firstOrCreate($data);

        return back()->with('status', 'Affectation enregistrée.');
    }

    public function destroy(Enseignement $enseignement)
    {
        $enseignement->delete();

        return back()->with('status', 'Affectation supprimée.');
    }
}
