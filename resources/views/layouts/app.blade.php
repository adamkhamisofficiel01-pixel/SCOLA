<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Tableau de bord') – SCOLA</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
@php $u = auth()->user(); @endphp
<header class="nav">
    <a class="logo" href="{{ route('dashboard') }}">SCOLA</a>
    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'on' : '' }}">Tableau de bord</a>
    @if($u->isAdmin())
        <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'on' : '' }}">Utilisateurs</a>
        <a href="{{ route('admin.classes.index') }}" class="{{ request()->routeIs('admin.classes.*') ? 'on' : '' }}">Classes</a>
        <a href="{{ route('admin.modules.index') }}" class="{{ request()->routeIs('admin.modules.*') ? 'on' : '' }}">Modules</a>
        <a href="{{ route('admin.enseignements.index') }}" class="{{ request()->routeIs('admin.enseignements.*') ? 'on' : '' }}">Affectations</a>
        <a href="{{ route('admin.notes.index') }}" class="{{ request()->routeIs('admin.notes.*') ? 'on' : '' }}">Notes</a>
    @elseif($u->isProfesseur())
        <a href="{{ route('prof.notes.index') }}" class="{{ request()->routeIs('prof.notes.index', 'prof.notes.edit') ? 'on' : '' }}">Mes notes</a>
        <a href="{{ route('prof.notes.create') }}" class="{{ request()->routeIs('prof.notes.create') ? 'on' : '' }}">Saisir des notes</a>
    @else
        <a href="{{ route('etudiant.resultats') }}" class="{{ request()->routeIs('etudiant.resultats') ? 'on' : '' }}">Mes résultats</a>
        <a href="{{ route('etudiant.releve') }}" class="{{ request()->routeIs('etudiant.releve') ? 'on' : '' }}">Relevé de notes</a>
    @endif
    <span class="sp"></span>
    <a href="{{ route('profil.edit') }}" class="who">{{ $u->nom_complet }} · {{ $u->role_label }}</a>
    <form method="POST" action="{{ route('logout') }}">@csrf <button type="submit">Déconnexion</button></form>
</header>

<main class="wrap">
    @if(session('status'))<div class="alert ok">{{ session('status') }}</div>@endif
    @if(session('error'))<div class="alert err">{{ session('error') }}</div>@endif
    @if(session('mdp_temporaire'))
        <div class="alert info">
            <b>Identifiants à transmettre à l'utilisateur</b> (affichés une seule fois) :
            identifiant <span class="mdp">{{ session('mdp_temporaire.username') }}</span>
            mot de passe provisoire <span class="mdp">{{ session('mdp_temporaire.password') }}</span>
        </div>
    @endif
    @if($errors->any())
        <div class="alert err"><ul style="margin:0;padding-left:18px">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    @yield('content')
</main>
</body>
</html>
