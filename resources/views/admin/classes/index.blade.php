@extends('layouts.app')
@section('title', 'Classes')
@section('content')
<div class="bar-top"><h1>Classes</h1><a class="btn" href="{{ route('admin.classes.create') }}">+ Nouvelle classe</a></div>
<div class="card"><div class="tw"><table>
    <tr><th>Nom</th><th>Niveau</th><th>Étudiants</th><th>Actions</th></tr>
    @forelse($classes as $c)
    <tr><td><b>{{ $c->nom }}</b></td><td>{{ $c->niveau ?? '—' }}</td><td>{{ $c->etudiants_count }}</td>
        <td><a class="btn sm sec" href="{{ route('admin.classes.edit', $c) }}">Modifier</a>
            <form class="inline" method="POST" action="{{ route('admin.classes.destroy', $c) }}" onsubmit="return confirm('Supprimer cette classe ? Les étudiants seront détachés.')">@csrf @method('DELETE')<button class="btn sm red">Supprimer</button></form></td></tr>
    @empty <tr><td colspan="4" class="muted">Aucune classe.</td></tr> @endforelse
</table></div></div>
@endsection
