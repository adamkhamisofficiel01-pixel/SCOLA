<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') – SCOLA</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="auth"><div class="box">
    <h1>SCOLA</h1>
    <p class="sub">Gestion et suivi de la scolarité</p>
    @if(session('status'))<div class="alert ok">{{ session('status') }}</div>@endif
    @if($errors->any())
        <div class="alert err">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    @endif
    @yield('content')
</div></div>
</body>
</html>
