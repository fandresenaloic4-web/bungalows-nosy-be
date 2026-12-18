<?php
declare(strict_types=1);

namespace Bungalows;

/**
 * R11 : taxe de séjour.
 * 2 000 Ar par adulte et par nuit, sur les 7 premières nuits seulement.
 * Les enfants sont exonérés et la taxe n'est jamais remisée.
 * Méthodes pures : aucune base de données, aucun date().
 */
final class Taxe
{
    /** Montant par adulte et par nuit, en ariary. */
    public const PAR_ADULTE_PAR_NUIT = 2000;

    /** Nombre de nuits taxées au maximum. */
    public const NUITS_TAXEES = 7;

    /** Nombre de nuits effectivement taxées (entre 0 et 7). */
    public static function nuitsTaxees(int $nuits): int
    {
        return min(max($nuits, 0), self::NUITS_TAXEES);
    }

    /** R11 : taxe = 2 000 × adultes × min(nuits, 7). */
    public static function montant(int $adultes, int $nuits): int
    {
        return max($adultes, 0) * self::nuitsTaxees($nuits) * self::PAR_ADULTE_PAR_NUIT;
    }
}
