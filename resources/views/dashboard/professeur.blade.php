@extends('layouts.app')
@section('title', 'Tableau de bord')
@section('content')
<div class="bar-top"><div><h1>Bonjour {{ auth()->user()->prenom }}</h1><p class="sub" style="margin:0">Vos classes et modules.</p></div>
    <a class="btn" href="{{ route('prof.notes.create') }}">+ Saisir des notes</a></div>

<div class="card">
    <h2>Mes classes et modules</h2>
    <div class="tw"><table>
        <tr><th>Classe</th><th>Module</th><th>Effectif</th><th>Notes</th><th>Moyenne</th><th>Min / Max</th><th></th></tr>
        @forelse($lignes as $l)
        <tr>
            <td><b>{{ $l['enseignement']->classe->nom }}</b></td>
            <td>{{ $l['enseignement']->module->nom }}</td>
            <td>{{ $l['effectif'] }}</td><td>{{ $l['nb_notes'] }}</td>
            <td>@if($l['moyenne'] !== null)<b class="{{ $l['moyenne'] >= 10 ? 'ok-t' : 'bad-t' }}">{{ number_format($l['moyenne'], 2, ',', '') }}</b>@else — @endif</td>
            <td>@if($l['min'] !== null){{ number_format($l['min'], 2, ',', '') }} / {{ number_format($l['max'], 2, ',', '') }}@else — @endif</td>
            <td><a class="btn sm sec" href="{{ route('prof.notes.create', ['enseignement' => $l['enseignement']->id]) }}">Saisir</a>
                <a class="btn sm sec" href="{{ route('prof.notes.index', ['enseignement' => $l['enseignement']->id]) }}">Voir</a></td>
        </tr>
        @empty
        <tr><td colspan="7" class="muted">Aucune classe ne vous est encore affectée. Contactez l'administration.</td></tr>
        @endforelse
    </table></div>
</div>

<div class="card">
    <h2>Mes dernières saisies</h2>
    <div class="tw"><table>
        <tr><th>Date</th><th>Étudiant</th><th>Module</th><th>Type</th><th>Note</th></tr>
        @forelse($dernieresNotes as $n)
        <tr><td>{{ $n->date_evaluation->format('d/m/Y') }}</td><td>{{ $n->etudiant->nom_complet }}</td><td>{{ $n->module->nom }}</td>
            <td>{{ $n->type_evaluation }}</td><td><b>{{ number_format($n->valeur, 2, ',', '') }}</b>/20</td></tr>
        @empty <tr><td colspan="5" class="muted">Aucune saisie pour le moment.</td></tr> @endforelse
    </table></div>
</div>
@endsection
