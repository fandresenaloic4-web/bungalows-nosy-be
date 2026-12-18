<?php

declare(strict_types=1);

namespace Bungalows;

final class Annulation
{
    private const POURCENT_ZERO = 0;
    private const POURCENT_30 = 30;
    private const POURCENT_70 = 70;
    private const POURCENT_100 = 100;

    private const SEUIL_14_JOURS = 14;
    private const SEUIL_7_JOURS = 7;
    private const SEUIL_2_JOURS = 2;

    public static function penalite(int $net, string $arrivee, string $dateAnnulation): int
    {
        $joursAvantArrivee = Dates::ecartJours($dateAnnulation, $arrivee);

        $pourcentage = self::pourcentagePenalite($joursAvantArrivee);

        return Montant::arrondiPourcentage($net, $pourcentage);
    }

    private static function pourcentagePenalite(int $joursAvantArrivee): int
    {
        if ($joursAvantArrivee >= self::SEUIL_14_JOURS) {
            return self::POURCENT_ZERO;
        }

        if ($joursAvantArrivee >= self::SEUIL_7_JOURS) {
            return self::POURCENT_30;
        }

        if ($joursAvantArrivee >= self::SEUIL_2_JOURS) {
            return self::POURCENT_70;
        }

        return self::POURCENT_100;
    }
}
