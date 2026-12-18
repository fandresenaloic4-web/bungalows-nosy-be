<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use Throwable;

/**
 * R15 : enregistrement d'une réservation.
 * Tous les contrôles et le devis sont refaits dans une transaction
 * BEGIN IMMEDIATE ... COMMIT / ROLLBACK (même en cas d'exception).
 */
final class Reservation
{
    public function __construct(private PDO $db)
    {
    }

    /**
     * Réserve un séjour si tout est valide.
     *
     * @return array{erreurs: string[], devis: array|null, id: int|null}
     */
    public function reserver(array $demande, string $dateDuJour): array
    {
        // BEGIN IMMEDIATE : prend le verrou d'écriture tout de suite (R15).
        // Le second client attend (busy_timeout) ou échoue au lieu de vérifier
        // un état déjà périmé.
        $this->db->exec('BEGIN IMMEDIATE');

        try {
            $resultat = $this->controlerEtEnregistrer($demande, $dateDuJour);

            if ($resultat['erreurs'] === []) {
                $this->db->exec('COMMIT');
            } else {
                $this->db->exec('ROLLBACK');
            }

            return $resultat;
        } catch (Throwable $e) {
            // En cas d'exception : on annule tout, puis on relance l'erreur.
            $this->db->exec('ROLLBACK');
            throw $e;
        }
    }

    /**
     * Contrôles, devis et insertion. Ne gère pas la transaction.
     *
     * @return array{erreurs: string[], devis: array|null, id: int|null}
     */
    private function controlerEtEnregistrer(array $demande, string $dateDuJour): array
    {
        $idBungalow = (int) ($demande['id_bungalow'] ?? 0);
        $arrivee = (string) ($demande['arrivee'] ?? '');
        $depart = (string) ($demande['depart'] ?? '');

        // Bungalow existant ?
        $requete = $this->db->prepare('SELECT * FROM bungalow WHERE id = :id');
        $requete->bindValue(':id', $idBungalow, PDO::PARAM_INT);
        $requete->execute();
        $bungalow = $requete->fetch();

        if ($bungalow === false) {
            return ['erreurs' => ['Bungalow introuvable.'], 'devis' => null, 'id' => null];
        }

        // R1, R3, R4
        $erreurs = Validation::verifier($demande, $dateDuJour, (int) $bungalow['capacite']);

        // R2
        if ($erreurs === [] && !(new Disponibilite($this->db))->estLibre($idBungalow, $arrivee, $depart)) {
            $erreurs[] = 'Ce bungalow est déjà occupé ou fermé sur cette période.';
        }

        // R7
        if ($erreurs === []) {
            $nuits = Dates::ecartJours($arrivee, $depart);
            $minimum = Tarif::sejourMinimal($arrivee, $depart);
            if ($nuits < $minimum) {
                $erreurs[] = 'Séjour trop court : minimum ' . $minimum . ' nuit(s) pour cette période.';
            }
        }

        if ($erreurs !== []) {
            return ['erreurs' => $erreurs, 'devis' => null, 'id' => null];
        }

        // R5 à R12 : devis complet.
        $devis = Devis::calculer($demande + ['bungalowId' => $idBungalow], $dateDuJour, $this->db);
        if ($devis['erreurs'] !== []) {
            return ['erreurs' => $devis['erreurs'], 'devis' => null, 'id' => null];
        }

        // Enregistrement : net, taxe et acompte (considéré comme versé).
        $insertion = $this->db->prepare(
            'INSERT INTO reservation
                (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
                 statut, net, taxe, verse, cree_le)
             VALUES
                (:id_bungalow, :nom_client, :email, :arrivee, :depart, :adultes, :enfants,
                 \'CONFIRMEE\', :net, :taxe, :verse, :cree_le)'
        );
        $insertion->bindValue(':id_bungalow', $idBungalow, PDO::PARAM_INT);
        $insertion->bindValue(':nom_client', (string) ($demande['nom_client'] ?? ''), PDO::PARAM_STR);
        $insertion->bindValue(':email', (string) ($demande['email'] ?? ''), PDO::PARAM_STR);
        $insertion->bindValue(':arrivee', $arrivee, PDO::PARAM_STR);
        $insertion->bindValue(':depart', $depart, PDO::PARAM_STR);
        $insertion->bindValue(':adultes', (int) ($demande['adultes'] ?? 0), PDO::PARAM_INT);
        $insertion->bindValue(':enfants', (int) ($demande['enfants'] ?? 0), PDO::PARAM_INT);
        $insertion->bindValue(':net', (int) $devis['net'], PDO::PARAM_INT);
        $insertion->bindValue(':taxe', (int) $devis['taxe'], PDO::PARAM_INT);
        $insertion->bindValue(':verse', (int) $devis['acompte'], PDO::PARAM_INT);
        $insertion->bindValue(':cree_le', $dateDuJour, PDO::PARAM_STR);
        $insertion->execute();

        $id = (int) $this->db->lastInsertId();

        return ['erreurs' => [], 'devis' => $devis, 'id' => $id];
    }
}
