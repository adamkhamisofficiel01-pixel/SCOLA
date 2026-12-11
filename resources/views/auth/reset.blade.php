@extends('layouts.guest')
@section('title', 'Nouveau mot de passe')
@section('content')
<form method="POST" action="{{ route('password.update') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <div class="f"><label for="email">Adresse e-mail</label>
        <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required></div>
    <div class="f"><label for="password">Nouveau mot de passe</label>
        <input id="password" type="password" name="password" required autofocus autocomplete="new-password">
        <div class="hint">8 caractères minimum, avec lettres et chiffres.</div></div>
    <div class="f"><label for="password_confirmation">Confirmer le mot de passe</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"></div>
    <button class="btn" style="width:100%">Enregistrer</button>
</form>
@endsection
