@extends('layouts.app')
@section('title', 'Saisir des notes')
@section('content')
<h1>Saisir des notes</h1><p class="sub">Une évaluation pour toute une classe. Laissez vide pour un étudiant absent. Notes sur 20 (virgule ou point).</p>

<div class="card" style="max-width:520px">
    <form method="GET"><label>Classe et module</label>
        <select name="enseignement" onchange="this.form.submit()"><option value="">— Choisir —</option>
            @foreach($enseignements as $e)<option value="{{ $e->id }}" @selected($enseignement && $enseignement->id === $e->id)>{{ $e->classe->nom }} – {{ $e->module->nom }}</option>@endforeach</select>
        @if($enseignements->isEmpty())<div class="hint">Aucune affectation : contactez l'administration.</div>@endif
    </form>
</div>

@if($enseignement)
<form method="POST" action="{{ route('prof.notes.store') }}">
    @csrf <input type="hidden" name="enseignement_id" value="{{ $enseignement->id }}">
    <div class="card">
        <h2>{{ $enseignement->module->nom }} – {{ $enseignement->classe->nom }}</h2>
        <div class="row">
            <div class="f"><label>Type d'évaluation</label><select name="type_evaluation">
                @foreach($types as $t)<option @selected(old('type_evaluation') === $t)>{{ $t }}</option>@endforeach</select></div>
            <div class="f"><label>Date</label><input type="date" name="date_evaluation" max="{{ now()->toDateString() }}" value="{{ old('date_evaluation', now()->toDateString()) }}" required></div>
            <div class="f"><label>Coefficient de l'évaluation</label><input type="number" name="coefficient" step="0.5" min="0.5" max="10" value="{{ old('coefficient', 1) }}" required></div>
        </div>
    </div>
    <div class="card"><div class="tw"><table>
        <tr><th>Matricule</th><th>Étudiant</th><th style="width:150px">Note /20</th></tr>
        @forelse($etudiants as $e)
        <tr><td>{{ $e->matricule ?? '—' }}</td><td>{{ $e->nom_complet }}</td>
            <td><input type="text" inputmode="decimal" name="notes[{{ $e->id }}]" value="{{ old('notes.'.$e->id) }}" placeholder="—"></td></tr>
        @empty <tr><td colspan="3" class="muted">Aucun étudiant actif dans cette classe.</td></tr> @endforelse
    </table></div>
    @if($etudiants->isNotEmpty())<p><button class="btn">Enregistrer les notes</button></p>@endif
    </div>
</form>
@endif
@endsection
