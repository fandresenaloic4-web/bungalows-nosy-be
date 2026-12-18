<?php
declare(strict_types=1);

namespace Bungalows;

/**
 * Niveau 2 : assemble les règles de tarification en un devis.
 * Toutes les méthodes sont pures (aucune base de données, aucun date()).
 *
 * Exemple :
 *   $devis = Devis::calculer(1332000, '2027-02-08', '2027-02-15', 2, 0, false, '2026-12-18');
 */
final class Devis
{
    /** Nombre de nuits entre l'arrivée (incluse) et le départ (exclu). */
    public static function nombreNuits(string $arrivee, string $depart): int
    {
        return Dates::ecartJours($arrivee, $depart);
    }

    /** Net = sous-total − remise (jamais négatif). */
    public static function net(int $sousTotal, int $montantRemise): int
    {
        return max($sousTotal - $montantRemise, 0);
    }

    /** Total = net + taxe. */
    public static function total(int $net, int $taxe): int
    {
        return $net + $taxe;
    }

    /**
     * Calcule toutes les lignes du devis.
     *
     * @param int    $sousTotal                 Somme des prix des nuits
     * @param string $arrivee                   Arrivée, AAAA-MM-JJ
     * @param string $depart                    Départ, AAAA-MM-JJ
     * @param int    $adultes                   Nombre d'adultes (pour la taxe)
     * @param int    $sejoursTermines           Séjours terminés du client (R9, comptés en base)
     * @param bool   $auMoinsUneNuitHauteSaison Vrai si une nuit du séjour est en haute saison (R9)
     * @param string $jour                      Date du jour simulée (R12)
     *
     * @return array{
     *     nuits: int, sousTotal: int,
     *     remise: array{pourcentage: int, type: string}, montantRemise: int,
     *     net: int, taxe: int, total: int, acompte: int
     * }
     */
    public static function calculer(
        int $sousTotal,
        string $arrivee,
        string $depart,
        int $adultes,
        int $sejoursTermines,
        bool $auMoinsUneNuitHauteSaison,
        string $jour
    ): array {
        $nuits = self::nombreNuits($arrivee, $depart);

        // R8 à R10 : la remise la plus forte.
        $remise = Remise::choisir($nuits, $sejoursTermines, $auMoinsUneNuitHauteSaison);
        $montantRemise = Remise::montant($sousTotal, $remise['pourcentage']);

        // R11 et R12.
        $net = self::net($sousTotal, $montantRemise);
        $taxe = Taxe::montant($adultes, $nuits);

        return [
            'nuits' => $nuits,
            'sousTotal' => $sousTotal,
            'remise' => $remise,
            'montantRemise' => $montantRemise,
            'net' => $net,
            'taxe' => $taxe,
            'total' => self::total($net, $taxe),
            'acompte' => Acompte::montant($net, $arrivee, $jour),
        ];
    }
}
