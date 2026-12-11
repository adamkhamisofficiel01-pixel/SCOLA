@extends('layouts.app')
@section('title', 'Notes')
@section('content')
<h1>Supervision des notes</h1><p class="sub">Consultation de toutes les notes enregistrées (la saisie est réalisée par les professeurs).</p>
<div class="card">
    <form method="GET" class="row" style="margin-bottom:14px;align-items:end">
        <div><label>Classe</label><select name="classe_id"><option value="">Toutes</option>
            @foreach($classes as $c)<option value="{{ $c->id }}" @selected(request('classe_id') == $c->id)>{{ $c->nom }}</option>@endforeach</select></div>
        <div><label>Module</label><select name="module_id"><option value="">Tous</option>
            @foreach($modules as $m)<option value="{{ $m->id }}" @selected(request('module_id') == $m->id)>{{ $m->nom }}</option>@endforeach</select></div>
        <div><button class="btn">Filtrer</button></div>
    </form>
    <div class="tw"><table>
        <tr><th>Date</th><th>Étudiant</th><th>Classe</th><th>Module</th><th>Type</th><th>Coef.</th><th>Note</th><th>Professeur</th></tr>
        @forelse($notes as $n)
        <tr><td>{{ $n->date_evaluation->format('d/m/Y') }}</td><td>{{ $n->etudiant->nom_complet }}</td><td>{{ $n->etudiant->classe?->nom ?? '—' }}</td>
            <td>{{ $n->module->nom }}</td><td>{{ $n->type_evaluation }}</td>
            <td>{{ rtrim(rtrim(number_format($n->coefficient, 1, ',', ''), '0'), ',') }}</td>
            <td><b>{{ number_format($n->valeur, 2, ',', '') }}</b>/20</td><td>{{ $n->professeur?->nom_complet ?? '—' }}</td></tr>
        @empty <tr><td colspan="8" class="muted">Aucune note.</td></tr> @endforelse
    </table></div>
    {{ $notes->links() }}
</div>
@endsection
