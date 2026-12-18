<?php

declare(strict_types=1);

namespace Bungalows;

use PDO;

/**
 * Recherche de la prochaine arrivée libre (Bonus A).
 */
final class ProchaineArrivee
{
    private const HORIZON_JOURS = 365;

    /**
     * @param int      $bungalowId     Bungalow recherché
     * @param int      $nbNuits        Nombre de nuits consécutives
     * @param string   $debutRecherche Date de début de recherche (AAAA-MM-JJ)
     * @param PDO|null $db             Connexion à utiliser (base de l'application par défaut)
     * @return string|null Première arrivée libre, ou null dans un horizon d'un an
     */
    public static function chercher(int $bungalowId, int $nbNuits, string $debutRecherche, ?PDO $db = null): ?string
    {
        if ($nbNuits < 1 || Dates::lire($debutRecherche) === null) {
            return null;
        }

        $db = $db ?? Base::ouvrir();
        $disponibilite = new Disponibilite($db);
        $finHorizon = Dates::ajouter($debutRecherche, self::HORIZON_JOURS);

        for ($arrivee = $debutRecherche; $arrivee < $finHorizon; $arrivee = Dates::ajouter($arrivee, 1)) {
            $depart = Dates::ajouter($arrivee, $nbNuits);
            if ($disponibilite->estLibre($bungalowId, $arrivee, $depart)) {
                return $arrivee;
            }
        }

        return null;
    }
}
