<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ModuleController extends Controller
{
    public function index()
    {
        return view('admin.modules.index', ['modules' => Module::withCount('notes')->orderBy('code')->get()]);
    }

    public function create()
    {
        return view('admin.modules.form', ['module' => new Module(['coefficient' => 1])]);
    }

    public function store(Request $request)
    {
        Module::create($this->validated($request));

        return redirect()->route('admin.modules.index')->with('status', 'Module créé.');
    }

    public function edit(Module $module)
    {
        return view('admin.modules.form', compact('module'));
    }

    public function update(Request $request, Module $module)
    {
        $module->update($this->validated($request, $module));

        return redirect()->route('admin.modules.index')->with('status', 'Module mis à jour.');
    }

    public function destroy(Module $module)
    {
        $module->delete();

        return redirect()->route('admin.modules.index')->with('status', 'Module supprimé.');
    }

    private function validated(Request $request, ?Module $module = null): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('modules', 'code')->ignore($module?->id)],
            'nom' => ['required', 'string', 'max:150'],
            'coefficient' => ['required', 'numeric', 'min:0.5', 'max:20'],
        ]);
    }
}
