<?php

declare(strict_types=1);

namespace Bungalows;

final class Validation
{
    
    private static function dateValide(string $date): bool
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return false;
        }

        return Dates::lire($date) !== null;
    }

    /**
     * Vérifie les dates d'arrivée et de départ (R1).
     *
     * @return array{valide: bool, erreurs: string[]}
     */
    public static function validerDates(string $arrivee, string $depart, string $dateJour): array
    {
        $erreurs = [];

        $arriveeValide = self::dateValide($arrivee);
        $departValide = self::dateValide($depart);
        $dateJourValide = self::dateValide($dateJour);

        if (!$arriveeValide) {
            $erreurs[] = "La date d'arrivée est invalide.";
        }

        if (!$departValide) {
            $erreurs[] = "La date de départ est invalide.";
        }

        if (!$dateJourValide) {
            $erreurs[] = "La date du jour (simulation) est invalide.";
        }

        // R1 : l'arrivée n'est pas dans le passé (arriver le jour même est permis)
        if ($arriveeValide && $dateJourValide && $arrivee < $dateJour) {
            $erreurs[] = "La date d'arrivée ne peut pas être dans le passé.";
        }

        // R1 : le départ est strictement après l'arrivée
        if ($arriveeValide && $departValide && $depart <= $arrivee) {
            $erreurs[] = "La date de départ doit être strictement après l'arrivée.";
        }

        return [
            'valide' => empty($erreurs),
            'erreurs' => $erreurs,
        ];
    }

    /**
     * Vérifie si le nombre de personnes respecte la capacité du bungalow (R3).
     * Capacité occupée = adultes + ceil(enfants / 2).
     *
     * @return array{valide: bool, erreurs: string[]}
     */
    public static function validerCapacite(int $adultes, int $enfants, int $capacite): array
    {
        $erreurs = [];

        if ($adultes < 0 || $enfants < 0 || $capacite < 0) {
            $erreurs[] = "Les nombres ne peuvent pas être négatifs.";
        } else {
            // R3 : deux enfants (moins de 12 ans) occupent une place
            $placesOccupees = $adultes + (int) ceil($enfants / 2);

            if ($placesOccupees > $capacite) {
                $erreurs[] = "La capacité du bungalow est dépassée.";
            }
        }

        return [
            'valide' => empty($erreurs),
            'erreurs' => $erreurs,
        ];
    }

    /**
     * Vérifie que le séjour ne dépasse pas 30 nuits (R4).
     *
     * @return array{valide: bool, erreurs: string[]}
     */
    public static function validerDuree(string $arrivee, string $depart): array
    {
        $erreurs = [];

        $dateArrivee = Dates::lire($arrivee);
        $dateDepart = Dates::lire($depart);

        if ($dateArrivee === null || $dateDepart === null) {
            $erreurs[] = "Les dates sont invalides.";
        } else {
            $nuits = Dates::ecartJours($arrivee, $depart);

            if ($depart <= $arrivee) {
                $erreurs[] = "Le départ doit être après l'arrivée.";
            } elseif ($nuits > 30) {
                $erreurs[] = "Le séjour ne peut pas dépasser 30 nuits.";
            }
        }

        return [
            'valide' => empty($erreurs),
            'erreurs' => $erreurs,
        ];
    }

    /**
     * Vérifie qu'il y a au moins un adulte (R4).
     *
     * @return array{valide: bool, erreurs: string[]}
     */
    public static function validerAdultes(int $adultes): array
    {
        $erreurs = [];

        if ($adultes < 1) {
            $erreurs[] = "Il faut au moins un adulte pour effectuer une réservation.";
        }

        return [
            'valide' => empty($erreurs),
            'erreurs' => $erreurs,
        ];
    }

    /**
     * @param array  $demande    Champs de la demande (arrivee, depart, adultes, enfants).
     * @param string $dateDuJour Date du jour simulée (AAAA-MM-JJ).
     * @param int    $capacite   Capacité du bungalow.
     * @return string[] Liste des messages de refus.
     */
    public static function verifier(array $demande, string $dateDuJour, int $capacite): array
    {
        $arrivee = (string) ($demande['arrivee'] ?? '');
        $depart = (string) ($demande['depart'] ?? '');
        $adultes = (int) ($demande['adultes'] ?? 0);
        $enfants = (int) ($demande['enfants'] ?? 0);

        $erreurs = [];

        $resultatDates = self::validerDates($arrivee, $depart, $dateDuJour);
        $erreurs = array_merge($erreurs, $resultatDates['erreurs']);

        if ($resultatDates['valide']) {
            $resultatDuree = self::validerDuree($arrivee, $depart);
            $erreurs = array_merge($erreurs, $resultatDuree['erreurs']);
        }

        $resultatCapacite = self::validerCapacite($adultes, $enfants, $capacite);
        $erreurs = array_merge($erreurs, $resultatCapacite['erreurs']);

        $resultatAdultes = self::validerAdultes($adultes);
        $erreurs = array_merge($erreurs, $resultatAdultes['erreurs']);

        return $erreurs;
    }
}
