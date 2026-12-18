<?php
declare(strict_types=1);

namespace Bungalows\Model;

use Bungalows\Base;
use PDO;

/**
 * Règle R2 : un bungalow est disponible si aucun séjour confirmé
 * et aucune fermeture ne partage au moins une nuit avec la période demandée.
 *
 * Les tables sont lues à travers les vues de data1.sql :
 *   - vue_reservation_active : réservations CONFIRMEE seulement ;
 *   - vue_occupation         : réservations confirmées + fermetures.
 */
final class Disponibilite
{
    private PDO $db;

    /**
     * @param PDO|null $db Connexion à utiliser. Sans connexion, la base de l'application est ouverte.
     */
    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Base::ouvrir();
    }

    /**
     * Vérifie qu'un bungalow est libre pour un séjour.
     * @param int      $bungalowId            Bungalow demandé
     * @param string   $arrivee               Arrivée, au format AAAA-MM-JJ
     * @param string   $depart                Départ, au format AAAA-MM-JJ
     * @param int|null $ignorerReservationId  Réservation à ne pas compter (utile pour modifier un séjour)
     */
    public function estLibre(int $bungalowId, string $arrivee, string $depart, ?int $ignorerReservationId = null): bool
    {
        $sql = <<<'SQL'
    SELECT COUNT(*) FROM (
        SELECT arrivee AS debut, depart AS fin
        FROM reservation
        WHERE id_bungalow = :bungalow
          AND statut = 'CONFIRMEE'
          AND id <> :ignorer
        UNION ALL
        SELECT debut, fin
        FROM fermeture
        WHERE id_bungalow = :bungalow
    )
    WHERE debut < :depart
      AND fin > :arrivee
    SQL;
        $requete = $this->db->prepare($sql);

        $requete->bindValue(':bungalow', $bungalowId, PDO::PARAM_INT);
        $requete->bindValue(':arrivee', $arrivee, PDO::PARAM_STR);
        $requete->bindValue(':depart', $depart, PDO::PARAM_STR);
        // -1 n'est l'identifiant d'aucune réservation : tout est compté quand on n'ignore rien.
        $requete->bindValue(':ignorer', $ignorerReservationId ?? -1, PDO::PARAM_INT);

        $requete->execute();

        // Aucune ligne en conflit => le bungalow est libre.
        return (int) $requete->fetchColumn() === 0;
    }
}
