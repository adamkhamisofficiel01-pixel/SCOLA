<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classe;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClasseController extends Controller
{
    public function index()
    {
        return view('admin.classes.index', ['classes' => Classe::withCount('etudiants')->orderBy('nom')->get()]);
    }

    public function create()
    {
        return view('admin.classes.form', ['classe' => new Classe()]);
    }

    public function store(Request $request)
    {
        Classe::create($this->validated($request));

        return redirect()->route('admin.classes.index')->with('status', 'Classe créée.');
    }

    public function edit(Classe $classe)
    {
        return view('admin.classes.form', compact('classe'));
    }

    public function update(Request $request, Classe $classe)
    {
        $classe->update($this->validated($request, $classe));

        return redirect()->route('admin.classes.index')->with('status', 'Classe mise à jour.');
    }

    public function destroy(Classe $classe)
    {
        $classe->delete();

        return redirect()->route('admin.classes.index')->with('status', 'Classe supprimée.');
    }

    private function validated(Request $request, ?Classe $classe = null): array
    {
        return $request->validate([
            'nom' => ['required', 'string', 'max:100', Rule::unique('classes', 'nom')->ignore($classe?->id)],
            'niveau' => ['nullable', 'string', 'max:100'],
        ]);
    }
}
