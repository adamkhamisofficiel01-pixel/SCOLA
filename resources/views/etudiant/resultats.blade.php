@extends('layouts.app')
@section('title', 'Mes résultats')
@section('content')
<div class="bar-top"><div><h1>Mes résultats</h1><p class="sub" style="margin:0">{{ $user->nom_complet }} · {{ $user->classe?->nom }}</p></div>
    <a class="btn sec" href="{{ route('etudiant.releve') }}">Relevé imprimable</a></div>

<div class="card"><span class="muted">Moyenne générale</span>
    <div class="big {{ $generale === null ? '' : ($generale >= 10 ? 'ok-t' : 'bad-t') }}">{{ $generale !== null ? number_format($generale, 2, ',', '') : '—' }}<small style="font-size:18px"> /20</small></div></div>

@forelse($parModule as $l)
<div class="card">
    <div class="bar-top"><h2 style="margin:0">{{ $l['module']->nom }} <span class="muted" style="font-weight:400">({{ $l['module']->code }} · coef. {{ rtrim(rtrim(number_format($l['module']->coefficient, 1, ',', ''), '0'), ',') }})</span></h2>
        <span>Moyenne : <b class="{{ $l['moyenne'] >= 10 ? 'ok-t' : 'bad-t' }}">{{ number_format($l['moyenne'], 2, ',', '') }}</b>/20</span></div>
    <div class="tw"><table>
        <tr><th>Date</th><th>Évaluation</th><th>Coef.</th><th>Note</th></tr>
        @foreach($l['notes'] as $n)
        <tr><td>{{ $n->date_evaluation->format('d/m/Y') }}</td><td>{{ $n->type_evaluation }}</td>
            <td>{{ rtrim(rtrim(number_format($n->coefficient, 1, ',', ''), '0'), ',') }}</td><td><b>{{ number_format($n->valeur, 2, ',', '') }}</b>/20</td></tr>
        @endforeach
    </table></div>
</div>
@empty
<div class="card muted">Aucune note n'a encore été publiée.</div>
@endforelse
@endsection
