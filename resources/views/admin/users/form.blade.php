@extends('layouts.app')
@section('title', $user->exists ? 'Modifier un utilisateur' : 'Nouvel utilisateur')
@section('content')
<h1>{{ $user->exists ? 'Modifier : '.$user->nom_complet : 'Nouvel utilisateur' }}</h1>
<p class="sub">L'adresse e-mail est obligatoire : elle sert uniquement à la réinitialisation du mot de passe. La connexion se fait avec le nom d'utilisateur.</p>

<div class="card" style="max-width:760px">
<form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}">
    @csrf @if($user->exists) @method('PUT') @endif
    <div class="row">
        <div class="f"><label>Nom</label><input name="nom" value="{{ old('nom', $user->nom) }}" required></div>
        <div class="f"><label>Prénom</label><input name="prenom" value="{{ old('prenom', $user->prenom) }}" required></div>
    </div>
    <div class="row">
        <div class="f"><label>Nom d'utilisateur (login)</label><input name="username" value="{{ old('username', $user->username) }}" required autocomplete="off">
            <div class="hint">Lettres, chiffres, tirets. Ex. : k.alaoui</div></div>
        <div class="f"><label>Adresse e-mail</label><input type="email" name="email" value="{{ old('email', $user->email) }}" required></div>
    </div>
    @php $roleActuel = old('role', $user->role); @endphp
    <div class="row">
        <div class="f"><label>Rôle</label>
            <select name="role" id="role" onchange="toggleEtu()" @disabled($user->id === auth()->id())>
                @foreach(\App\Models\User::ROLES as $k => $v)<option value="{{ $k }}" @selected($roleActuel === $k)>{{ $v }}</option>@endforeach
            </select>
            @if($user->id === auth()->id())<input type="hidden" name="role" value="{{ $user->role }}">@endif</div>
        <div class="f"><label>Mot de passe {{ $user->exists ? '(laisser vide = inchangé)' : 'provisoire' }}</label>
            <input type="text" name="password" autocomplete="new-password" placeholder="{{ $user->exists ? '' : 'Vide = généré automatiquement' }}">
            <div class="hint">8 caractères minimum, lettres et chiffres.</div></div>
    </div>
    <div class="row" id="blocEtu">
        <div class="f"><label>Classe</label><select name="classe_id"><option value="">— Aucune —</option>
            @foreach($classes as $c)<option value="{{ $c->id }}" @selected((string) old('classe_id', $user->classe_id) === (string) $c->id)>{{ $c->nom }}</option>@endforeach</select></div>
        <div class="f"><label>Matricule</label><input name="matricule" value="{{ old('matricule', $user->matricule) }}"></div>
    </div>
    @if($user->id !== auth()->id())
    <div class="f"><label style="font-weight:400"><input type="checkbox" name="actif" value="1" style="width:auto" @checked(old('actif', $user->actif))> Compte actif</label></div>
    @endif
    <button class="btn">Enregistrer</button> <a class="btn sec" href="{{ route('admin.users.index') }}">Annuler</a>
</form>
</div>
<script>
function toggleEtu(){var r=document.getElementById('role').value;document.getElementById('blocEtu').style.display=(r==='etudiant')?'':'none';}
toggleEtu();
</script>
@endsection
