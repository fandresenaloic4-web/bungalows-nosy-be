<?php
declare(strict_types=1);

namespace Bungalows;

/**
 * R8 et R9 : remises de longue durée et de fidélité.
 * Méthodes pures : aucune base de données, aucun date().
 */
final class Remise
{
    /** Nombre de nuits à partir duquel la remise est de 10 %. */
    public const NUITS_REMISE_10 = 7;

    /** Nombre de nuits à partir duquel la remise est de 15 %. */
    public const NUITS_REMISE_15 = 14;

    /** Nombre de séjours terminés à partir duquel la remise de fidélité est de 5 %. */
    public const SEJOURS_REMISE_5 = 2;

    /** Nombre de séjours terminés à partir duquel la remise de fidélité est de 8 %. */
    public const SEJOURS_REMISE_8 = 5;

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

    /**
     * R9 : 0 %, 5 % à partir de 2 séjours terminés, 8 % à partir de 5.
     * La remise ne s'applique pas si au moins une nuit du séjour est en haute saison.
     *
     * Le nombre de séjours terminés est compté en base par l'appelant :
     * réservations CONFIRMEE du même courriel dont le départ est <= à la date du jour.
     */
    public static function pourcentageFidelite(int $sejoursTermines, bool $auMoinsUneNuitHauteSaison): int
    {
        if ($auMoinsUneNuitHauteSaison) {
            return 0;
        }
        if ($sejoursTermines >= self::SEJOURS_REMISE_8) {
            return 8;
        }
        if ($sejoursTermines >= self::SEJOURS_REMISE_5) {
            return 5;
        }
        return 0;
    }

    /** R9 : le courriel identifie le client ; majuscules et espaces autour ignorés. */
    public static function normaliserEmail(string $email): string
    {
        return strtoupper(trim($email));
    }
}
