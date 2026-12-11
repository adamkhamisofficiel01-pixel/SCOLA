@extends('layouts.guest')
@section('title', 'Connexion')
@section('content')
<form method="POST" action="{{ route('login.post') }}">
    @csrf
    <div class="f"><label for="username">Nom d'utilisateur</label>
        <input id="username" name="username" value="{{ old('username') }}" autocomplete="username" required autofocus></div>
    <div class="f"><label for="password">Mot de passe</label>
        <input id="password" type="password" name="password" autocomplete="current-password" required></div>
    <div class="f"><label style="font-weight:400"><input type="checkbox" name="remember" value="1" style="width:auto"> Se souvenir de moi</label></div>
    <button class="btn" style="width:100%">Se connecter</button>
    <p style="text-align:center;margin:16px 0 0"><a href="{{ route('password.request') }}">Mot de passe oublié ?</a></p>
</form>
@endsection
