@extends('layouts.app')
@section('title', 'Modules')
@section('content')
<div class="bar-top"><div><h1>Modules (matières)</h1><p class="sub" style="margin:0">Le coefficient intervient dans le calcul de la moyenne générale.</p></div>
    <a class="btn" href="{{ route('admin.modules.create') }}">+ Nouveau module</a></div>
<div class="card"><div class="tw"><table>
    <tr><th>Code</th><th>Nom</th><th>Coefficient</th><th>Notes</th><th>Actions</th></tr>
    @forelse($modules as $m)
    <tr><td>{{ $m->code }}</td><td><b>{{ $m->nom }}</b></td><td>{{ rtrim(rtrim(number_format($m->coefficient, 1, ',', ''), '0'), ',') }}</td><td>{{ $m->notes_count }}</td>
        <td><a class="btn sm sec" href="{{ route('admin.modules.edit', $m) }}">Modifier</a>
            <form class="inline" method="POST" action="{{ route('admin.modules.destroy', $m) }}" onsubmit="return confirm('Supprimer ce module et toutes ses notes ?')">@csrf @method('DELETE')<button class="btn sm red">Supprimer</button></form></td></tr>
    @empty <tr><td colspan="5" class="muted">Aucun module.</td></tr> @endforelse
</table></div></div>
@endsection
