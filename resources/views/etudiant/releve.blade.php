@extends('layouts.app')
@section('title', 'Relevé de notes')
@section('content')
<div class="bar-top noprint"><h1>Relevé de notes</h1><button class="btn" onclick="window.print()">Imprimer / PDF</button></div>
<div class="releve">
    <h2 style="text-align:center;font-size:22px;margin-bottom:2px">RELEVÉ DE NOTES</h2>
    <p style="text-align:center" class="muted">Édité le {{ now()->format('d/m/Y') }}</p>
    <p><b>Étudiant :</b> {{ $user->nom_complet }}<br>
       <b>Classe :</b> {{ $user->classe?->nom ?? '—' }} @if($user->classe?->niveau) ({{ $user->classe->niveau }}) @endif<br>
       @if($user->matricule)<b>Matricule :</b> {{ $user->matricule }}@endif</p>
    <table>
        <tr><th>Code</th><th>Module</th><th>Coef.</th><th>Nb. éval.</th><th>Moyenne /20</th></tr>
        @foreach($parModule as $l)
        <tr><td>{{ $l['module']->code }}</td><td>{{ $l['module']->nom }}</td>
            <td>{{ rtrim(rtrim(number_format($l['module']->coefficient, 1, ',', ''), '0'), ',') }}</td>
            <td>{{ $l['notes']->count() }}</td><td><b>{{ number_format($l['moyenne'], 2, ',', '') }}</b></td></tr>
        @endforeach
        <tr><td colspan="4" style="text-align:right"><b>Moyenne générale</b></td>
            <td><b>{{ $generale !== null ? number_format($generale, 2, ',', '') : '—' }}</b></td></tr>
    </table>
    @if($generale !== null)
        <p style="margin-top:18px"><b>Décision :</b> {{ $generale >= $seuil ? 'ADMIS' : 'NON ADMIS' }}</p>
    @endif
</div>
@endsection
