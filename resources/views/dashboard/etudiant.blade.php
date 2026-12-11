@extends('layouts.app')
@section('title', 'Tableau de bord')
@section('content')
<h1>Bonjour {{ $user->prenom }}</h1>
<p class="sub">{{ $user->classe?->nom ?? 'Aucune classe assignée' }} @if($user->matricule)· matricule {{ $user->matricule }}@endif</p>

<div class="grid g4" style="margin-bottom:20px">
    <div class="stat"><span>Moyenne générale</span>
        <b class="{{ $generale === null ? '' : ($generale >= 10 ? 'ok-t' : 'bad-t') }}">{{ $generale !== null ? number_format($generale, 2, ',', '') : '—' }}<small style="font-size:14px"> /20</small></b></div>
    <div class="stat"><span>Rang dans la classe</span><b>{{ $rang ? $rang.' / '.$effectif : '—' }}</b></div>
    <div class="stat"><span>Modules évalués</span><b>{{ $parModule->count() }}</b></div>
    <div class="stat"><span>Décision</span><b style="font-size:20px">@if($generale === null)—@elseif($generale >= 10)<span class="badge ok">Admis</span>@else<span class="badge bad">Non admis</span>@endif</b></div>
</div>

<div class="grid g2">
<div class="card">
    <h2>Moyennes par module</h2>
    @forelse($parModule as $l)
        <div style="margin-bottom:12px">
            <div style="display:flex;justify-content:space-between"><span>{{ $l['module']->nom }} <span class="muted">(coef. {{ rtrim(rtrim(number_format($l['module']->coefficient, 1, ',', ''), '0'), ',') }})</span></span>
                <b>{{ number_format($l['moyenne'], 2, ',', '') }}</b></div>
            <div class="bar {{ $l['moyenne'] >= 10 ? 'ok' : 'bad' }}"><i style="width:{{ min(100, $l['moyenne'] * 5) }}%"></i></div>
        </div>
    @empty <p class="muted">Aucune note pour le moment.</p> @endforelse
    <a href="{{ route('etudiant.resultats') }}">Voir le détail →</a>
</div>
<div class="card">
    <h2>Dernières notes</h2>
    <table>
        @forelse($dernieresNotes as $n)
        <tr><td>{{ $n->date_evaluation->format('d/m/Y') }}</td><td>{{ $n->module->nom }}<div class="muted" style="font-size:12px">{{ $n->type_evaluation }}</div></td>
            <td style="text-align:right"><b>{{ number_format($n->valeur, 2, ',', '') }}</b>/20</td></tr>
        @empty <tr><td class="muted">Aucune note pour le moment.</td></tr> @endforelse
    </table>
</div>
</div>
@endsection
