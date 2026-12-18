<?php
declare(strict_types=1);

namespace Bungalows;

/**
 * R8 : remise de longue durée sur le total des nuits.
 * Méthode pure : aucune base de données, aucun date().
 */
final class Remise
{
    /** Nombre de nuits à partir duquel la remise est de 10 %. */
    public const NUITS_REMISE_10 = 7;

    /** Nombre de nuits à partir duquel la remise est de 15 %. */
    public const NUITS_REMISE_15 = 14;

    /** R8 : 0 %, 10 % à partir de 7 nuits, 15 % à partir de 14 nuits. */
    public static function pourcentageLongueDuree(int $nuits): int
    {
        if ($nuits >= self::NUITS_REMISE_15) {
            return 15;
        }
        if ($nuits >= self::NUITS_REMISE_10) {
            return 10;
        }
        return 0;
    }
}
