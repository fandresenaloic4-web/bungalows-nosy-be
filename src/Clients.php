<?php

declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Clients
{
    public static function nbSejoursTermines(string $email, string $dateDuJour, ?PDO $db = null): int
    {
        $db = $db ?? Base::ouvrir();
        $emailNormalise = strtolower(trim($email));

        $requete = $db->prepare(
            "SELECT COUNT(*)
             FROM reservation
             WHERE statut = 'CONFIRMEE'
               AND depart <= :dateDuJour
               AND LOWER(TRIM(email)) = :email"
        );

        $requete->bindValue(':dateDuJour', $dateDuJour, PDO::PARAM_STR);
        $requete->bindValue(':email', $emailNormalise, PDO::PARAM_STR);
        $requete->execute();

        return (int) $requete->fetchColumn();
    }
}
