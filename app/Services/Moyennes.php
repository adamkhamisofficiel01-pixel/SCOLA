<?php

namespace App\Services;

use Illuminate\Support\Collection;

/**
 * Règles de calcul (à confirmer avec l'établissement, cf. cahier des charges §10) :
 *  - moyenne d'un module  = somme(note × coef. de l'évaluation) / somme(coef. des évaluations)
 *  - moyenne générale     = somme(moyenne module × coef. du module) / somme(coef. des modules notés)
 *  - arrondi à 2 décimales ; admission si moyenne générale >= SEUIL
 */
class Moyennes
{
    public const SEUIL = 10.0;

    /** Moyenne pondérée de notes (collection de Note). */
    public static function moyenneNotes(Collection $notes): ?float
    {
        $total = $notes->sum('coefficient');
        if ($total <= 0) {
            return null;
        }

        return round($notes->sum(fn ($n) => $n->valeur * $n->coefficient) / $total, 2);
    }

    /**
     * Détail par module pour un ensemble de notes (avec relation module chargée).
     * @return Collection<int, array{module:\App\Models\Module, notes:Collection, moyenne:?float}>
     */
    public static function parModule(Collection $notes): Collection
    {
        return $notes->groupBy('module_id')->map(fn ($groupe) => [
            'module' => $groupe->first()->module,
            'notes' => $groupe->sortBy('date_evaluation')->values(),
            'moyenne' => self::moyenneNotes($groupe),
        ])->sortBy(fn ($l) => $l['module']->nom)->values();
    }

    /** Moyenne générale à partir du détail par module. */
    public static function generale(Collection $parModule): ?float
    {
        $lignes = $parModule->filter(fn ($l) => $l['moyenne'] !== null);
        $coefs = $lignes->sum(fn ($l) => (float) $l['module']->coefficient);
        if ($coefs <= 0) {
            return null;
        }

        return round($lignes->sum(fn ($l) => $l['moyenne'] * (float) $l['module']->coefficient) / $coefs, 2);
    }

    public static function generaleDesNotes(Collection $notes): ?float
    {
        return self::generale(self::parModule($notes));
    }
}
