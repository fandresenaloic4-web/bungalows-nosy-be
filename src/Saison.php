<?php

declare(strict_types=1);

namespace Bungalows;


final class Saison
{
    private const COEFFICIENT_BASSE = 100;
    private const COEFFICIENT_MOYENNE = 120;
    private const COEFFICIENT_HAUTE = 150;

    private const DEBUT_MOYENNE_MAI = '05-01';
    private const FIN_MOYENNE_JUILLET = '07-14';
    private const DEBUT_HAUTE_JUILLET = '07-15';
    private const FIN_HAUTE_SEPTEMBRE = '09-15';
    private const DEBUT_MOYENNE_SEPTEMBRE = '09-16';
    private const FIN_MOYENNE_NOVEMBRE = '11-30';
    private const DEBUT_BASSE_DECEMBRE = '12-01';
    private const FIN_BASSE_DECEMBRE = '12-14';
    private const DEBUT_HAUTE_DECEMBRE = '12-15';
    private const FIN_HAUTE_JANVIER = '01-05';
    private const DEBUT_BASSE_JANVIER = '01-06';
    private const FIN_BASSE_AVRIL = '04-30';

    /**
     * Retourne le coefficient de saison pour une nuit (R5)
     * @param string $nuit Date de la nuit (AAAA-MM-JJ)
     * @return int Coefficient (100, 120 ou 150)
     */
    public static function coefficient(string $nuit): int
    {
        $moisJour = substr($nuit, 5, 5); // MM-JJ

        // Haute saison : 15 déc -> 5 jan (à cheval sur l'année)
        if ($moisJour >= self::DEBUT_HAUTE_DECEMBRE || $moisJour <= self::FIN_HAUTE_JANVIER) {
            return self::COEFFICIENT_HAUTE;
        }

        // Basse saison : 6 jan -> 30 avr
        if ($moisJour >= self::DEBUT_BASSE_JANVIER && $moisJour <= self::FIN_BASSE_AVRIL) {
            return self::COEFFICIENT_BASSE;
        }

        // Moyenne saison : 1 mai -> 14 juil
        if ($moisJour >= self::DEBUT_MOYENNE_MAI && $moisJour <= self::FIN_MOYENNE_JUILLET) {
            return self::COEFFICIENT_MOYENNE;
        }

        // Haute saison : 15 juil -> 15 sept
        if ($moisJour >= self::DEBUT_HAUTE_JUILLET && $moisJour <= self::FIN_HAUTE_SEPTEMBRE) {
            return self::COEFFICIENT_HAUTE;
        }

        // Moyenne saison : 16 sept -> 30 nov
        if ($moisJour >= self::DEBUT_MOYENNE_SEPTEMBRE && $moisJour <= self::FIN_MOYENNE_NOVEMBRE) {
            return self::COEFFICIENT_MOYENNE;
        }

        // Basse saison : 1 déc -> 14 déc
        return self::COEFFICIENT_BASSE;
    }

    /**
     * Indique si la nuit est en haute saison (R5).
     *
     * @param string $nuit Date de la nuit (AAAA-MM-JJ)
     * @return bool true si haute saison
     */
    public static function estHauteSaison(string $nuit): bool
    {
        return self::coefficient($nuit) === self::COEFFICIENT_HAUTE;
    }
}
