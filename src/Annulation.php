<?php

declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Annulation
{
    private const POURCENT_ZERO = 0;
    private const POURCENT_30 = 30;
    private const POURCENT_70 = 70;
    private const POURCENT_100 = 100;

    private const SEUIL_14_JOURS = 14;
    private const SEUIL_7_JOURS = 7;
    private const SEUIL_2_JOURS = 2;

    private const COEFFICIENT_HAUTE_SAISON = 150;
    private const MULTIPLICATEUR_HAUTE_SAISON = 2;

    public static function penalite(int $net, string $arrivee, string $dateAnnulation): int
    {
        $joursAvantArrivee = Dates::ecartJours($dateAnnulation, $arrivee);
        $hauteSaison = Saison::coefficient($arrivee) === self::COEFFICIENT_HAUTE_SAISON;
        $pourcentage = self::pourcentagePenalite($joursAvantArrivee, $hauteSaison);

        return Montant::arrondiPourcentage($net, $pourcentage);
    }

    public static function annuler(int $reservationId, string $dateAnnulation, ?PDO $db = null): array
    {
        $db = $db ?? Base::ouvrir();

        $requete = $db->prepare('SELECT * FROM reservation WHERE id = :id');
        $requete->bindValue(':id', $reservationId, PDO::PARAM_INT);
        $requete->execute();
        $reservation = $requete->fetch();

        if ($reservation === false) {
            return ['ok' => false, 'message' => 'Réservation introuvable.'];
        }

        if ($reservation['statut'] === 'ANNULEE') {
            return ['ok' => false, 'message' => 'Cette réservation est déjà annulée.'];
        }

        if ($dateAnnulation >= $reservation['depart']) {
            return ['ok' => false, 'message' => 'Le séjour est déjà terminé : annulation impossible.'];
        }

        $net = (int) $reservation['net'];
        $verse = (int) $reservation['verse'];
        $penalite = self::penalite($net, (string) $reservation['arrivee'], $dateAnnulation);
        $remboursement = max(0, $verse - $penalite);
        $resteDu = max(0, $penalite - $verse);

        $miseAJour = $db->prepare(
            "UPDATE reservation
             SET statut = 'ANNULEE', penalite = :penalite, remboursement = :remboursement, annulee_le = :dateAnnulation
             WHERE id = :id"
        );

        $miseAJour->bindValue(':id', $reservationId, PDO::PARAM_INT);
        $miseAJour->bindValue(':penalite', $penalite, PDO::PARAM_INT);
        $miseAJour->bindValue(':remboursement', $remboursement, PDO::PARAM_INT);
        $miseAJour->bindValue(':dateAnnulation', $dateAnnulation, PDO::PARAM_STR);
        $miseAJour->execute();

        $message = 'Réservation annulée. Pénalité : ' . $penalite . ' Ar, remboursement : ' . $remboursement . ' Ar';

        if ($resteDu > 0) {
            $message .= ', reste dû : ' . $resteDu . ' Ar';
        }

        $message .= '.';

        return ['ok' => true, 'message' => $message];
    }

    private static function pourcentagePenalite(int $joursAvantArrivee, bool $hauteSaison): int
    {
        $multiplicateur = $hauteSaison ? self::MULTIPLICATEUR_HAUTE_SAISON : 1;

        if ($joursAvantArrivee >= self::SEUIL_14_JOURS * $multiplicateur) {
            return self::POURCENT_ZERO;
        }

        if ($joursAvantArrivee >= self::SEUIL_7_JOURS * $multiplicateur) {
            return self::POURCENT_30;
        }

        if ($joursAvantArrivee >= self::SEUIL_2_JOURS * $multiplicateur) {
            return self::POURCENT_70;
        }

        return self::POURCENT_100;
    }
}
