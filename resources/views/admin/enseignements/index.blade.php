@extends('layouts.app')
@section('title', 'Affectations')
@section('content')
<h1>Affectations des professeurs</h1>
<p class="sub">Un professeur ne peut saisir des notes que pour les couples classe / module qui lui sont affectés.</p>

<div class="card">
    <h2>Nouvelle affectation</h2>
    <form method="POST" action="{{ route('admin.enseignements.store') }}" class="row" style="align-items:end">
        @csrf
        <div><label>Professeur</label><select name="professeur_id" required><option value="">—</option>
            @foreach($professeurs as $p)<option value="{{ $p->id }}">{{ $p->nom_complet }}</option>@endforeach</select></div>
        <div><label>Classe</label><select name="classe_id" required><option value="">—</option>
            @foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->nom }}</option>@endforeach</select></div>
        <div><label>Module</label><select name="module_id" required><option value="">—</option>
            @foreach($modules as $m)<option value="{{ $m->id }}">{{ $m->code }} – {{ $m->nom }}</option>@endforeach</select></div>
        <div><button class="btn">Affecter</button></div>
    </form>
</div>

<div class="card"><div class="tw"><table>
    <tr><th>Professeur</th><th>Classe</th><th>Module</th><th></th></tr>
    @forelse($enseignements as $e)
    <tr><td><b>{{ $e->professeur->nom_complet }}</b></td><td>{{ $e->classe->nom }}</td><td>{{ $e->module->nom }}</td>
        <td><form class="inline" method="POST" action="{{ route('admin.enseignements.destroy', $e) }}" onsubmit="return confirm('Retirer cette affectation ?')">@csrf @method('DELETE')<button class="btn sm red">Retirer</button></form></td></tr>
    @empty <tr><td colspan="4" class="muted">Aucune affectation.</td></tr> @endforelse
</table></div></div>
@endsection
