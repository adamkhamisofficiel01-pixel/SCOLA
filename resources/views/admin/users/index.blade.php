@extends('layouts.app')
@section('title', 'Utilisateurs')
@section('content')
<div class="bar-top"><div><h1>Utilisateurs</h1><p class="sub" style="margin:0">Création et gestion des comptes (administrateur, professeurs, étudiants).</p></div>
    <div><a class="btn" href="{{ route('admin.users.create', ['role' => 'professeur']) }}">+ Professeur</a>
         <a class="btn sec" href="{{ route('admin.users.create', ['role' => 'etudiant']) }}">+ Étudiant</a>
         <a class="btn sec" href="{{ route('admin.users.create', ['role' => 'admin']) }}">+ Administrateur</a></div></div>

<div class="card">
    <form method="GET" class="row" style="margin-bottom:14px;align-items:end">
        <div><label>Recherche</label><input name="q" value="{{ request('q') }}" placeholder="Nom, identifiant, e-mail…"></div>
        <div><label>Rôle</label><select name="role"><option value="">Tous</option>
            @foreach(\App\Models\User::ROLES as $k => $v)<option value="{{ $k }}" @selected(request('role') === $k)>{{ $v }}</option>@endforeach</select></div>
        <div><button class="btn">Filtrer</button> <a class="btn sec" href="{{ route('admin.users.index') }}">Réinitialiser</a></div>
    </form>
    <div class="tw"><table>
        <tr><th>Nom</th><th>Identifiant</th><th>E-mail</th><th>Rôle</th><th>Classe</th><th>Statut</th><th>Actions</th></tr>
        @forelse($users as $u)
        <tr>
            <td><b>{{ $u->nom_complet }}</b></td><td>{{ $u->username }}</td><td>{{ $u->email }}</td>
            <td><span class="badge {{ $u->role === 'admin' ? 'warn' : '' }}">{{ $u->role_label }}</span></td>
            <td>@if($u->isProfesseur()){{ $u->enseignements()->with('classe')->get()->pluck('classe.nom')->unique()->implode(', ') ?: '—' }}@else{{ $u->classe?->nom ?? '—' }}@endif</td>
            <td>@if($u->actif)<span class="badge ok">Actif</span>@else<span class="badge bad">Désactivé</span>@endif</td>
            <td style="white-space:nowrap">
                <a class="btn sm sec" href="{{ route('admin.users.edit', $u) }}">Modifier</a>
                <form class="inline" method="POST" action="{{ route('admin.users.reset', $u) }}">@csrf
                    <button class="btn sm sec" title="Envoyer un e-mail de réinitialisation">✉ Mot de passe</button></form>
                @if($u->id !== auth()->id())
                <form class="inline" method="POST" action="{{ route('admin.users.toggle', $u) }}">@csrf @method('PATCH')
                    <button class="btn sm sec">{{ $u->actif ? 'Désactiver' : 'Activer' }}</button></form>
                <form class="inline" method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Supprimer définitivement ce compte et ses notes ?')">@csrf @method('DELETE')
                    <button class="btn sm red">Supprimer</button></form>
                @endif
            </td>
        </tr>
        @empty <tr><td colspan="7" class="muted">Aucun utilisateur trouvé.</td></tr> @endforelse
    </table></div>
    {{ $users->links() }}
</div>
@endsection