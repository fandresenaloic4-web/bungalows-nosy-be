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

        $net = $sousTotal;
        $typeRemise = 'AUCUNE';
        $montantRemise = 0;

        // R9 (comptage) : nombre de séjours terminés du client
        $nbSejoursTermines = Clients::nbSejoursTermines($email, $dateDuJour, $db);
        $contientHauteSaison = Tarif::contientHauteSaison($arrivee, $depart);

        if (class_exists(Remise::class)) {
            $remise = Remise::meilleure($sousTotal, $nbNuits, $nbSejoursTermines, $contientHauteSaison);
            $typeRemise = (string) ($remise['type'] ?? 'AUCUNE');
            $montantRemise = (int) ($remise['montant'] ?? 0);
            $net = $sousTotal - $montantRemise;
            $lignes[] = ['Remise', $typeRemise . ($montantRemise > 0 ? ' (-' . $montantRemise . ' Ar)' : '')];
        } else {
            $lignes[] = ['Séjours terminés (client)', $nbSejoursTermines];
            $lignes[] = ['Contient haute saison', $contientHauteSaison ? 'Oui' : 'Non'];
        }

        $lignes[] = ['Net', $net . ' Ar'];

        $taxe = 0;
        if (class_exists(Taxe::class)) {
            $taxe = Taxe::calculer($adultes, $nbNuits);
            $lignes[] = ['Taxe de séjour', $taxe . ' Ar'];
        }

        $total = $net + $taxe;
        $lignes[] = ['Total à payer', $total . ' Ar'];

        if (class_exists(Acompte::class)) {
            $acompte = Acompte::calculer($net, $arrivee, $dateDuJour);
            $lignes[] = ['Acompte', $acompte . ' Ar'];
        }

        return [
            'erreurs' => [],
            'lignes' => $lignes,
            'detail' => $detail,
            'reservable' => true,
        ];
    }
}
