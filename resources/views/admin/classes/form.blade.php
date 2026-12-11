@extends('layouts.app')
@section('title', 'Classe')
@section('content')
<h1>{{ $classe->exists ? 'Modifier la classe' : 'Nouvelle classe' }}</h1><p class="sub"></p>
<div class="card" style="max-width:520px"><form method="POST" action="{{ $classe->exists ? route('admin.classes.update', $classe) : route('admin.classes.store') }}">
    @csrf @if($classe->exists) @method('PUT') @endif
    <div class="f"><label>Nom (ex. L2 Informatique)</label><input name="nom" value="{{ old('nom', $classe->nom) }}" required></div>
    <div class="f"><label>Niveau</label><input name="niveau" value="{{ old('niveau', $classe->niveau) }}"></div>
    <button class="btn">Enregistrer</button> <a class="btn sec" href="{{ route('admin.classes.index') }}">Annuler</a>
</form></div>
@endsection
