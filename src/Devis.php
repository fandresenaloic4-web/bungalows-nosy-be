<?php

declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Devis
{
    /**
     * @param array  $demande    Demande (bungalowId, arrivee, depart, adultes, enfants, email)
     * @param string $dateDuJour Date du jour simulée (AAAA-MM-JJ)
     * @return array{erreurs: string[], lignes: array<int, array{0:string,1:string|int}>, detail: array<int, array{nuit:string,prix:int}>, reservable: bool}
     */
    public static function calculer(array $demande, string $dateDuJour, ?PDO $db = null): array
    {
        $db = $db ?? Base::ouvrir();
        $bungalowId = (int) ($demande['bungalowId'] ?? $demande['id_bungalow'] ?? 0);
        $arrivee = (string) ($demande['arrivee'] ?? '');
        $depart = (string) ($demande['depart'] ?? '');
        $adultes = (int) ($demande['adultes'] ?? 0);
        $enfants = (int) ($demande['enfants'] ?? 0);
        $email = (string) ($demande['email'] ?? '');

        $requete = $db->prepare('SELECT * FROM bungalow WHERE id = :id');
        $requete->bindValue(':id', $bungalowId, PDO::PARAM_INT);
        $requete->execute();
        $bungalow = $requete->fetch();

        if ($bungalow === false) {
            return [
                'erreurs' => ['Bungalow introuvable.'],
                'lignes' => [],
                'detail' => [],
                'reservable' => false,
            ];
        }

        $detail = Tarif::detailNuits((int) $bungalow['prix_base'], $arrivee, $depart);
        $nbNuits = count($detail);
        $sousTotal = Tarif::sousTotal($detail);

        $lignes = [];
        $lignes[] = ['Bungalow', $bungalow['nom']];
        $lignes[] = ['Nombre de nuits', $nbNuits];
        $lignes[] = ['Sous-total nuits', $sousTotal . ' Ar'];

        // R9 (comptage) : nombre de séjours terminés du client.
        $nbSejoursTermines = Clients::nbSejoursTermines($email, $dateDuJour, $db);
        $contientHauteSaison = Tarif::contientHauteSaison($arrivee, $depart);

        // R8 à R10 : la remise la plus forte, puis son montant.
        $remise = Remise::choisir($nbNuits, $nbSejoursTermines, $contientHauteSaison);
        $montantRemise = Remise::montant($sousTotal, $remise['pourcentage']);
        $net = $sousTotal - $montantRemise;

        $lignes[] = ['Séjours terminés (client)', $nbSejoursTermines];
        $lignes[] = ['Remise', $remise['type'] . ($montantRemise > 0 ? ' (-' . $montantRemise . ' Ar)' : '')];
        $lignes[] = ['Net', $net . ' Ar'];

        // R11 : taxe de séjour.
        $taxe = Taxe::montant($adultes, $nbNuits);
        $lignes[] = ['Taxe de séjour', $taxe . ' Ar'];

        $total = $net + $taxe;
        $lignes[] = ['Total à payer', $total . ' Ar'];

        // R12 : acompte.
        $acompte = Acompte::montant($net, $arrivee, $dateDuJour);
        $lignes[] = ['Acompte', $acompte . ' Ar'];

        return [
            'erreurs' => [],
            'lignes' => $lignes,
            'detail' => $detail,
            'reservable' => true,
            // Valeurs numériques : servent à enregistrer la réservation (R15).
            'nuits' => $nbNuits,
            'sousTotal' => $sousTotal,
            'montantRemise' => $montantRemise,
            'net' => $net,
            'taxe' => $taxe,
            'total' => $total,
            'acompte' => $acompte,
        ];
    }
}
