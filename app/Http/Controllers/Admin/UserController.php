<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classe;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password as PasswordRule;

/** Gestion des comptes : réservée à l'administrateur (directeur / responsable de la scolarité). */
class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::with('classe')
            ->when($request->filled('role'), fn ($q) => $q->where('role', $request->role))
            ->when($request->filled('q'), function ($q) use ($request) {
                $t = '%'.$request->q.'%';
                $q->where(fn ($w) => $w->where('nom', 'like', $t)->orWhere('prenom', 'like', $t)
                    ->orWhere('username', 'like', $t)->orWhere('email', 'like', $t));
            })
            ->orderBy('role')->orderBy('nom')->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create(Request $request)
    {
        return view('admin.users.form', [
            'user' => new User(['role' => $request->query('role', 'professeur'), 'actif' => true]),
            'classes' => Classe::orderBy('nom')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        // Mot de passe provisoire : saisi par l'admin ou généré automatiquement.
        $mdp = $data['password'] ?? null;
        if (! $mdp) {
            $mdp = Str::password(10, symbols: false);
        }
        $data['password'] = $mdp;
        $data['actif'] = $request->boolean('actif');

        $user = User::create($this->nettoyer($data));

        return redirect()->route('admin.users.index')
            ->with('status', "Compte « {$user->username} » créé.")
            ->with('mdp_temporaire', ['username' => $user->username, 'password' => $mdp]);
    }

    public function edit(User $user)
    {
        return view('admin.users.form', ['user' => $user, 'classes' => Classe::orderBy('nom')->get()]);
    }

    public function update(Request $request, User $user)
    {
        $data = $this->validated($request, $user);
        $data['actif'] = $request->boolean('actif');

        // L'admin connecté ne peut pas se désactiver ni changer son propre rôle.
        if ($user->id === $request->user()->id) {
            $data['actif'] = true;
            $data['role'] = $user->role;
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($this->nettoyer($data));

        return redirect()->route('admin.users.index')->with('status', 'Compte mis à jour.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['users' => 'Vous ne pouvez pas supprimer votre propre compte.']);
        }
        $user->delete();

        return redirect()->route('admin.users.index')->with('status', 'Compte supprimé.');
    }

    /** Activer / désactiver un compte. */
    public function toggle(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['users' => 'Vous ne pouvez pas désactiver votre propre compte.']);
        }
        $user->update(['actif' => ! $user->actif]);

        return back()->with('status', $user->actif ? 'Compte activé.' : 'Compte désactivé.');
    }

    /** Envoie à l'utilisateur un e-mail de réinitialisation de mot de passe. */
    public function sendReset(User $user)
    {
        $status = Password::sendResetLink(['email' => $user->email]);

        return back()->with(
            $status === Password::RESET_LINK_SENT ? 'status' : 'error',
            $status === Password::RESET_LINK_SENT
                ? "E-mail de réinitialisation envoyé à {$user->email}."
                : __($status)
        );
    }

    private function validated(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('users', 'username')->ignore($user?->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'classe_id' => ['nullable', 'exists:classes,id'],
            'matricule' => ['nullable', 'string', 'max:50', Rule::unique('users', 'matricule')->ignore($user?->id)],
            'password' => ['nullable', PasswordRule::min(8)->letters()->numbers()],
        ]);
    }

    /** La classe et le matricule n'ont de sens que pour les étudiants. */
    private function nettoyer(array $data): array
    {
        if (($data['role'] ?? null) !== 'etudiant') {
            $data['classe_id'] = null;
            $data['matricule'] = null;
        }
        $data['matricule'] = $data['matricule'] ?: null;

        return $data;
    }
}
