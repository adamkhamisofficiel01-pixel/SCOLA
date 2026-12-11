@extends('layouts.app')
@section('title', 'Modifier une note')
@section('content')
<h1>Modifier une note</h1><p class="sub">{{ $note->etudiant->nom_complet }} · {{ $note->module->nom }}</p>
<div class="card" style="max-width:560px"><form method="POST" action="{{ route('prof.notes.update', $note) }}">
    @csrf @method('PUT')
    <div class="row">
        <div class="f"><label>Note /20</label><input type="text" inputmode="decimal" name="valeur" value="{{ old('valeur', $note->valeur) }}" required></div>
        <div class="f"><label>Coefficient</label><input type="number" step="0.5" min="0.5" max="10" name="coefficient" value="{{ old('coefficient', $note->coefficient) }}" required></div>
    </div>
    <div class="row">
        <div class="f"><label>Type</label><select name="type_evaluation">
            @foreach($types as $t)<option @selected(old('type_evaluation', $note->type_evaluation) === $t)>{{ $t }}</option>@endforeach</select></div>
        <div class="f"><label>Date</label><input type="date" name="date_evaluation" max="{{ now()->toDateString() }}" value="{{ old('date_evaluation', $note->date_evaluation->toDateString()) }}" required></div>
    </div>
    <div class="f"><label>Commentaire (facultatif)</label><input name="commentaire" value="{{ old('commentaire', $note->commentaire) }}"></div>
    <button class="btn">Enregistrer</button> <a class="btn sec" href="{{ route('prof.notes.index') }}">Annuler</a>
</form></div>
@endsection
