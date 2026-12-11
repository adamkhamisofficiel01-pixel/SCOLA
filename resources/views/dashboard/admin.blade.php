@extends('layouts.app')
@section('title', 'Tableau de bord')
@section('content')
<h1>Tableau de bord – Administration</h1>
<p class="sub">Vue d'ensemble de la scolarité.</p>

<div class="grid g4" style="margin-bottom:20px">
    <div class="stat"><b>{{ $stats['etudiants'] }}</b><span>Étudiants</span></div>
    <div class="stat"><b>{{ $stats['professeurs'] }}</b><span>Professeurs</span></div>
    <div class="stat"><b>{{ $stats['classes'] }}</b><span>Classes</span></div>
    <div class="stat"><b>{{ $stats['modules'] }}</b><span>Modules</span></div>
    <div class="stat"><b>{{ $stats['notes'] }}</b><span>Notes saisies</span></div>
    <div class="stat"><b>{{ $stats['inactifs'] }}</b><span>Comptes désactivés</span></div>
</div>

<div class="card">
    <div class="bar-top"><h2 style="margin:0">Résultats par classe</h2>
        <a class="btn sm" href="{{ route('admin.users.create') }}">+ Ajouter un utilisateur</a></div>
    <div class="tw"><table>
        <tr><th>Classe</th><th>Effectif</th><th>Moyenne de la classe</th><th>Admis (≥ 10)</th></tr>
        @forelse($classes as $l)
        <tr>
            <td><b>{{ $l['classe']->nom }}</b> <span class="muted">{{ $l['classe']->niveau }}</span></td>
            <td>{{ $l['effectif'] }}</td>
            <td>@if($l['moyenne'] !== null)
                <div style="display:flex;gap:10px;align-items:center"><b>{{ number_format($l['moyenne'], 2, ',', ' ') }}</b>
                <div class="bar {{ $l['moyenne'] >= 10 ? 'ok' : 'bad' }}" style="flex:1"><i style="width:{{ min(100, $l['moyenne'] * 5) }}%"></i></div></div>
                @else <span class="muted">—</span> @endif</td>
            <td>@if($l['evalues']) {{ $l['admis'] }} / {{ $l['evalues'] }} ({{ round($l['admis'] / $l['evalues'] * 100) }} %) @else <span class="muted">—</span> @endif</td>
        </tr>
        @empty
        <tr><td colspan="4" class="muted">Aucune classe. <a href="{{ route('admin.classes.create') }}">Créer une classe</a></td></tr>
        @endforelse
    </table></div>
</div>

<div class="card">
    <h2>Dernières notes saisies</h2>
    <div class="tw"><table>
        <tr><th>Date</th><th>Étudiant</th><th>Module</th><th>Note</th><th>Saisie par</th></tr>
        @forelse($dernieresNotes as $n)
        <tr><td>{{ $n->date_evaluation->format('d/m/Y') }}</td><td>{{ $n->etudiant->nom_complet }}</td><td>{{ $n->module->nom }}</td>
            <td><b>{{ number_format($n->valeur, 2, ',', '') }}</b>/20</td><td>{{ $n->professeur?->nom_complet ?? '—' }}</td></tr>
        @empty <tr><td colspan="5" class="muted">Aucune note pour le moment.</td></tr> @endforelse
    </table></div>
</div>
@endsection
