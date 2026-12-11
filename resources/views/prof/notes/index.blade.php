@extends('layouts.app')
@section('title', 'Mes notes')
@section('content')
<div class="bar-top"><h1>Mes notes</h1><a class="btn" href="{{ route('prof.notes.create', $filtre ? ['enseignement' => $filtre->id] : []) }}">+ Saisir des notes</a></div>
<div class="card">
    <form method="GET" class="row" style="margin-bottom:14px;align-items:end">
        <div><label>Classe / module</label><select name="enseignement" onchange="this.form.submit()"><option value="">Toutes mes classes</option>
            @foreach($enseignements as $e)<option value="{{ $e->id }}" @selected($filtre && $filtre->id === $e->id)>{{ $e->classe->nom }} – {{ $e->module->nom }}</option>@endforeach</select></div>
    </form>
    <div class="tw"><table>
        <tr><th>Date</th><th>Étudiant</th><th>Module</th><th>Type</th><th>Coef.</th><th>Note</th><th></th></tr>
        @forelse($notes as $n)
        <tr><td>{{ $n->date_evaluation->format('d/m/Y') }}</td><td>{{ $n->etudiant->nom_complet }}</td><td>{{ $n->module->nom }}</td><td>{{ $n->type_evaluation }}</td>
            <td>{{ rtrim(rtrim(number_format($n->coefficient, 1, ',', ''), '0'), ',') }}</td><td><b>{{ number_format($n->valeur, 2, ',', '') }}</b>/20</td>
            <td style="white-space:nowrap"><a class="btn sm sec" href="{{ route('prof.notes.edit', $n) }}">Modifier</a>
                <form class="inline" method="POST" action="{{ route('prof.notes.destroy', $n) }}" onsubmit="return confirm('Supprimer cette note ?')">@csrf @method('DELETE')<button class="btn sm red">Supprimer</button></form></td></tr>
        @empty <tr><td colspan="7" class="muted">Aucune note enregistrée.</td></tr> @endforelse
    </table></div>
    {{ $notes->links() }}
</div>
@endsection
