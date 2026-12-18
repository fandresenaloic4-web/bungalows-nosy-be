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

    private const COEFFICIENT_HAUTE_SAISON = 150;
    private const MULTIPLICATEUR_HAUTE_SAISON = 2;

    public static function penalite(int $net, string $arrivee, string $dateAnnulation): int
    {
        $joursAvantArrivee = Dates::ecartJours($dateAnnulation, $arrivee);
        $hauteSaison = Saison::coefficient($arrivee) === self::COEFFICIENT_HAUTE_SAISON;

        $pourcentage = self::pourcentagePenalite($joursAvantArrivee, $hauteSaison);

        return Montant::arrondiPourcentage($net, $pourcentage);
    }

    private static function pourcentagePenalite(int $joursAvantArrivee, bool $hauteSaison): int
    {
        $multiplicateur = $hauteSaison ? self::MULTIPLICATEUR_HAUTE_SAISON : 1;

        if ($joursAvantArrivee >= self::SEUIL_14_JOURS * $multiplicateur) {
            return self::POURCENT_ZERO;
        }

        if ($joursAvantArrivee >= self::SEUIL_7_JOURS * $multiplicateur) {
            return self::POURCENT_30;
        }

        if ($joursAvantArrivee >= self::SEUIL_2_JOURS * $multiplicateur) {
            return self::POURCENT_70;
        }

        return self::POURCENT_100;
    }
}
