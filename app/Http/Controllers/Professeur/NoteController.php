<?php

namespace App\Http\Controllers\Professeur;

use App\Http\Controllers\Controller;
use App\Models\Enseignement;
use App\Models\Note;
use App\Services\Moyennes;
use Illuminate\Http\Request;

/** Saisie / modification des notes : uniquement pour les classes et modules affectés au professeur. */
class NoteController extends Controller
{
    public const TYPES = ['Devoir', 'Contrôle', 'TP', 'Examen', 'Oral', 'Projet'];

    private function mesEnseignements(Request $request)
    {
        return Enseignement::with(['classe', 'module'])
            ->where('professeur_id', $request->user()->id)->get()
            ->sortBy(fn ($e) => $e->classe->nom.$e->module->nom)->values();
    }

    private function peutGerer(Request $request, Note $note): bool
    {
        $note->loadMissing('etudiant');

        return Enseignement::where('professeur_id', $request->user()->id)
            ->where('module_id', $note->module_id)
            ->where('classe_id', $note->etudiant->classe_id)
            ->exists();
    }

    public function index(Request $request)
    {
        $enseignements = $this->mesEnseignements($request);
        $filtre = $enseignements->firstWhere('id', (int) $request->query('enseignement'));
        $cibles = $filtre ? collect([$filtre]) : $enseignements;

        $query = Note::with(['etudiant', 'module']);
        if ($cibles->isEmpty()) {
            $query->whereRaw('1 = 0');
        } else {
            $query->where(function ($q) use ($cibles) {
                foreach ($cibles as $e) {
                    $q->orWhere(fn ($w) => $w->where('module_id', $e->module_id)
                        ->whereHas('etudiant', fn ($s) => $s->where('classe_id', $e->classe_id)));
                }
            });
        }

        return view('prof.notes.index', [
            'enseignements' => $enseignements,
            'filtre' => $filtre,
            'notes' => $query->latest('date_evaluation')->latest('id')->paginate(20)->withQueryString(),
        ]);
    }

    /** Saisie groupée : une évaluation pour tous les étudiants d'une classe. */
    public function create(Request $request)
    {
        $enseignements = $this->mesEnseignements($request);
        $enseignement = $enseignements->firstWhere('id', (int) $request->query('enseignement'));
        $etudiants = $enseignement
            ? $enseignement->classe->etudiants()->where('actif', true)->orderBy('nom')->orderBy('prenom')->get()
            : collect();

        return view('prof.notes.create', [
            'enseignements' => $enseignements,
            'enseignement' => $enseignement,
            'etudiants' => $etudiants,
            'types' => self::TYPES,
        ]);
    }

    public function store(Request $request)
    {
        $request->merge(['notes' => collect($request->input('notes', []))
            ->map(fn ($v) => is_string($v) ? str_replace(',', '.', trim($v)) : $v)->all()]);

        $data = $request->validate([
            'enseignement_id' => ['required', 'integer'],
            'type_evaluation' => ['required', 'string', 'max:50'],
            'date_evaluation' => ['required', 'date', 'before_or_equal:today'],
            'coefficient' => ['required', 'numeric', 'min:0.5', 'max:10'],
            'notes' => ['required', 'array'],
            'notes.*' => ['nullable', 'numeric', 'between:0,20'],
        ]);

        $enseignement = Enseignement::with('classe')
            ->where('professeur_id', $request->user()->id)->findOrFail($data['enseignement_id']);

        $ids = $enseignement->classe->etudiants()->where('actif', true)->pluck('id')->all();
        $nb = 0;

        foreach ($data['notes'] as $etudiantId => $valeur) {
            if ($valeur === null || $valeur === '' || ! in_array((int) $etudiantId, $ids, true)) {
                continue;
            }
            Note::create([
                'etudiant_id' => $etudiantId,
                'module_id' => $enseignement->module_id,
                'professeur_id' => $request->user()->id,
                'type_evaluation' => $data['type_evaluation'],
                'valeur' => $valeur,
                'coefficient' => $data['coefficient'],
                'date_evaluation' => $data['date_evaluation'],
            ]);
            $nb++;
        }

        if ($nb === 0) {
            return back()->withInput()->withErrors(['notes' => 'Saisissez au moins une note.']);
        }

        return redirect()->route('prof.notes.index', ['enseignement' => $enseignement->id])
            ->with('status', "{$nb} note(s) enregistrée(s).");
    }

    public function edit(Request $request, Note $note)
    {
        abort_unless($this->peutGerer($request, $note), 403);

        return view('prof.notes.edit', ['note' => $note->load(['etudiant', 'module']), 'types' => self::TYPES]);
    }

    public function update(Request $request, Note $note)
    {
        abort_unless($this->peutGerer($request, $note), 403);

        $request->merge(['valeur' => str_replace(',', '.', (string) $request->input('valeur'))]);
        $data = $request->validate([
            'type_evaluation' => ['required', 'string', 'max:50'],
            'valeur' => ['required', 'numeric', 'between:0,20'],
            'coefficient' => ['required', 'numeric', 'min:0.5', 'max:10'],
            'date_evaluation' => ['required', 'date', 'before_or_equal:today'],
            'commentaire' => ['nullable', 'string', 'max:255'],
        ]);

        $note->update($data + ['professeur_id' => $request->user()->id]);

        return redirect()->route('prof.notes.index')->with('status', 'Note modifiée.');
    }

    public function destroy(Request $request, Note $note)
    {
        abort_unless($this->peutGerer($request, $note), 403);
        $note->delete();

        return back()->with('status', 'Note supprimée.');
    }
}
