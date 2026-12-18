<?php

declare(strict_types=1);

namespace Bungalows;

final class Tarif
{
    private const POURCENT_NORMAL = 100;
    private const POURCENT_WEEKEND = 120;
    private const DIVISEUR_ARRONDI = 10000;
    private const MOITIE_DIVISEUR_ARRONDI = 5000;

    private const JOUR_VENDREDI = 5;
    private const JOUR_SAMEDI = 6;

    private const NUITS_MINIMUM_HAUTE_SAISON = 3;
    private const NUITS_MINIMUM_FETES = 5;
    private const NUITS_MINIMUM_DEFAUT = 1;

    private const FETES_DEBUT = '12-24';
    private const FETES_FIN = '01-01';

    
    private static function estWeekend(string $nuit): bool
    {
        $jourSemaine = (int) date('N', strtotime($nuit));

        return $jourSemaine === self::JOUR_VENDREDI
            || $jourSemaine === self::JOUR_SAMEDI;
    }

    private static function estNuitDeFetes(string $nuit): bool
    {
        $moisJour = substr($nuit, 5, 5);

        return $moisJour >= self::FETES_DEBUT
            || $moisJour <= self::FETES_FIN;
    }


    public static function prixNuit(int $prixBase, string $nuit): int
    {
        $coefficientSaison = Saison::coefficient($nuit);

        $coefficientWeekend = self::estWeekend($nuit)
            ? self::POURCENT_WEEKEND
            : self::POURCENT_NORMAL;

        $valeur = $prixBase * $coefficientSaison * $coefficientWeekend;

        return intdiv(
            $valeur + self::MOITIE_DIVISEUR_ARRONDI,
            self::DIVISEUR_ARRONDI
        );
    }

    public static function detailNuits(int $prixBase, string $arrivee, string $depart): array
    {
        $detail = [];

        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $detail[] = [
                'nuit' => $nuit,
                'prix' => self::prixNuit($prixBase, $nuit),
            ];
        }

        return $detail;
    }

    public static function sousTotal(array $detail): int
    {
        $total = 0;

        foreach ($detail as $ligne) {
            $total += (int) $ligne['prix'];
        }

        return $total;
    }

    public static function contientHauteSaison(string $arrivee, string $depart): bool
    {
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            if (Saison::estHauteSaison($nuit)) {
                return true;
            }
        }

        return false;
    }


    public static function sejourMinimal(string $arrivee, string $depart): int
    {
        $contientFetes = false;
        $contientHauteSaison = false;

        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            if (self::estNuitDeFetes($nuit)) {
                $contientFetes = true;
            }

            if (Saison::estHauteSaison($nuit)) {
                $contientHauteSaison = true;
            }
        }

        if ($contientFetes) {
            return self::NUITS_MINIMUM_FETES;
        }

        if ($contientHauteSaison) {
            return self::NUITS_MINIMUM_HAUTE_SAISON;
        }

        return self::NUITS_MINIMUM_DEFAUT;
    }

}

