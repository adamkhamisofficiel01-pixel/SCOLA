@extends('layouts.app')
@section('title', 'Module')
@section('content')
<h1>{{ $module->exists ? 'Modifier le module' : 'Nouveau module' }}</h1><p class="sub"></p>
<div class="card" style="max-width:520px"><form method="POST" action="{{ $module->exists ? route('admin.modules.update', $module) : route('admin.modules.store') }}">
    @csrf @if($module->exists) @method('PUT') @endif
    <div class="row">
        <div class="f"><label>Code</label><input name="code" value="{{ old('code', $module->code) }}" required></div>
        <div class="f"><label>Coefficient</label><input name="coefficient" type="number" step="0.5" min="0.5" value="{{ old('coefficient', $module->coefficient) }}" required></div>
    </div>
    <div class="f"><label>Nom</label><input name="nom" value="{{ old('nom', $module->nom) }}" required></div>
    <button class="btn">Enregistrer</button> <a class="btn sec" href="{{ route('admin.modules.index') }}">Annuler</a>
</form></div>
@endsection
