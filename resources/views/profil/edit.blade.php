@extends('layouts.app')
@section('title', 'Mon profil')
@section('content')
<h1>Mon profil</h1>
<p class="sub">{{ $user->nom_complet }} · {{ $user->role_label }} · identifiant <b>{{ $user->username }}</b>
    @if($user->classe) · classe {{ $user->classe->nom }} @endif</p>
<div class="card" style="max-width:560px">
    <form method="POST" action="{{ route('profil.update') }}">
        @csrf @method('PUT')
        <div class="f"><label>Adresse e-mail</label><input type="email" name="email" value="{{ old('email', $user->email) }}" required>
            <div class="hint">Utilisée pour la réinitialisation du mot de passe.</div></div>
        <h2 style="margin-top:22px">Changer le mot de passe</h2>
        <div class="f"><label>Mot de passe actuel</label><input type="password" name="current_password" autocomplete="current-password"></div>
        <div class="row">
            <div class="f"><label>Nouveau mot de passe</label><input type="password" name="password" autocomplete="new-password"></div>
            <div class="f"><label>Confirmation</label><input type="password" name="password_confirmation" autocomplete="new-password"></div>
        </div>
        <div class="hint" style="margin-bottom:12px">Laissez vide pour conserver le mot de passe actuel.</div>
        <button class="btn">Enregistrer</button>
    </form>
</div>
@endsection
