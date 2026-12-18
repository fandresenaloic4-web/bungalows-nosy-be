<?php
declare(strict_types=1);

namespace Bungalows;

/**
 * R12 : acompte payé en ligne.
 * 30 % du net, arrondi au millier d'ariary supérieur, sans dépasser le net.
 * Si l'arrivée est dans moins de 7 jours, le net entier est exigé.
 * Méthodes pures : la date du jour est un paramètre, aucun date().
 */
final class Acompte
{
    /** Pourcentage du net demandé en acompte. */
    public const POURCENTAGE = 30;

    /** En dessous de ce nombre de jours avant l'arrivée, le net entier est exigé. */
    public const SEUIL_JOURS = 7;

    /** Vrai si l'arrivée est dans moins de 7 jours (aujourd'hui ou déjà passée incluse). */
    public static function estUrgent(string $arrivee, string $jour): bool
    {
        return Dates::ecartJours($jour, $arrivee) < self::SEUIL_JOURS;
    }

    /** 30 % du net, arrondi au supérieur (pour ne pas perdre d'ariary avant l'arrondi au millier). */
    public static function trentePourCent(int $net): int
    {
        return intdiv($net * self::POURCENTAGE + 99, 100);
    }

    /**
     * @param int    $net     Total des nuits après remise, hors taxe
     * @param string $arrivee Arrivée, au format AAAA-MM-JJ
     * @param string $jour    Date du jour (simulation), au format AAAA-MM-JJ
     */
    public static function montant(int $net, string $arrivee, string $jour): int
    {
        $net = max($net, 0);

        // Arrivée proche : le net entier est exigé.
        if (self::estUrgent($arrivee, $jour)) {
            return $net;
        }

        // Sinon : 30 % arrondis au millier supérieur, sans dépasser le net.
        return min(Montant::arrondiAuMilleSuperieur(self::trentePourCent($net)), $net);
    }
}
