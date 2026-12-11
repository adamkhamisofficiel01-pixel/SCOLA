<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classe;
use App\Models\Module;
use App\Models\Note;
use App\Models\User;
use Illuminate\Http\Request;

/** Supervision : l'administrateur consulte toutes les notes (lecture seule). */
class NoteController extends Controller
{
    public function index(Request $request)
    {
        $notes = Note::with(['etudiant.classe', 'module', 'professeur'])
            ->when($request->filled('module_id'), fn ($q) => $q->where('module_id', $request->module_id))
            ->when($request->filled('classe_id'), fn ($q) => $q->whereHas('etudiant', fn ($e) => $e->where('classe_id', $request->classe_id)))
            ->latest('date_evaluation')->latest('id')
            ->paginate(20)->withQueryString();

        return view('admin.notes.index', [
            'notes' => $notes,
            'classes' => Classe::orderBy('nom')->get(),
            'modules' => Module::orderBy('nom')->get(),
        ]);
    }
}
