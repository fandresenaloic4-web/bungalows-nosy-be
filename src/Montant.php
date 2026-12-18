<?php
declare(strict_types=1);

namespace Bungalows;

/**
 * Outils de calcul sur les montants. Tous les montants sont des entiers, en ariary.
 * Aucun nombre à virgule n'est utilisé dans les calculs d'argent.
 */
final class Montant
{
    /**
     * Calcule valeur × pourcentage / diviseur, arrondi à l'entier le plus proche
     * (0,5 vers le haut), uniquement avec des entiers.
     *
     * arrondiPourcentage(1332000, 10)    donne 133200  (10 % de 1 332 000)
     * arrondiPourcentage(180000, 18000, 10000) donne 324000 (150 % × 120 %, prix d'une nuit)
     *
     * @param int $valeur      Montant de départ, en ariary (positif ou nul)
     * @param int $pourcentage Pourcentage entier (ou produit de pourcentages si $diviseur le compense)
     * @param int $diviseur    Diviseur strictement positif (100 par défaut)
     */
    public static function arrondiPourcentage(int $valeur, int $pourcentage, int $diviseur = 100): int
    {
        return intdiv($valeur * $pourcentage + intdiv($diviseur, 2), $diviseur);
    }

    /**
     * Arrondit un montant au millier d'ariary supérieur (utile pour l'acompte, R12).
     * Un montant déjà multiple de 1 000 reste inchangé.
     *
     * arrondiAuMilleSuperieur(183600) donne 184000
     * arrondiAuMilleSuperieur(184000) donne 184000
     */
    public static function arrondiAuMilleSuperieur(int $valeur): int
    {
        return intdiv($valeur + 999, 1000) * 1000;
    }
}