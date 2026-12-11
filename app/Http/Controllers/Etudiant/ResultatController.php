<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Services\Moyennes;
use Illuminate\Http\Request;

/** Un étudiant ne voit QUE ses propres notes (filtrage sur l'utilisateur connecté). */
class ResultatController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $parModule = Moyennes::parModule($user->notes()->with('module')->get());

        return view('etudiant.resultats', [
            'user' => $user,
            'parModule' => $parModule,
            'generale' => Moyennes::generale($parModule),
        ]);
    }

    /** Relevé de notes imprimable. */
    public function releve(Request $request)
    {
        $user = $request->user()->load('classe');
        $parModule = Moyennes::parModule($user->notes()->with('module')->get());

        return view('etudiant.releve', [
            'user' => $user,
            'parModule' => $parModule,
            'generale' => Moyennes::generale($parModule),
            'seuil' => Moyennes::SEUIL,
        ]);
    }
}
