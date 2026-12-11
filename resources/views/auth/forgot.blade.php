@extends('layouts.guest')
@section('title', 'Mot de passe oublié')
@section('content')
<p class="sub" style="text-align:left">Saisissez l'adresse e-mail enregistrée par l'administration : vous recevrez un lien pour choisir un nouveau mot de passe.</p>
<form method="POST" action="{{ route('password.email') }}">
    @csrf
    <div class="f"><label for="email">Adresse e-mail</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus></div>
    <button class="btn" style="width:100%">Envoyer le lien</button>
    <p style="text-align:center;margin:16px 0 0"><a href="{{ route('login') }}">← Retour à la connexion</a></p>
</form>
@endsection
