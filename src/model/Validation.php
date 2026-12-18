
<?php

class Validation
{
    //Vérifie si une date est réelle et au format AAAA-MM-JJ.
    private function dateValide(string $date): bool
    {
        // Vérifier le format exact
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return false;
        }

        // Séparer année, mois et jour
        $parts = explode('-', $date);

        $annee = (int) $parts[0];
        $mois  = (int) $parts[1];
        $jour  = (int) $parts[2];

        // Vérifier que la date existe réellement
        return checkdate($mois, $jour, $annee);
    }

    //Vérifie les dates d'arrivée et de départ.
    public function validerDates(string $arrivee, string $depart): array
    {
        $erreurs = [];

        // 1. Vérifier que les deux dates sont réelles
        $arriveeValide = $this->dateValide($arrivee);
        $departValide = $this->dateValide($depart);

        if (!$arriveeValide) {
            $erreurs[] = "La date d'arrivée est invalide.";
        }

        if (!$departValide) {
            $erreurs[] = "La date de départ est invalide.";
        }

        // 2. Vérifier que l'arrivée n'est pas dans le passé
        if ($arriveeValide && $arrivee < date('Y-m-d')) {
            $erreurs[] = "La date d'arrivée ne peut pas être dans le passé.";
        }

        // 3. Vérifier que le départ est après l'arrivée
        if ($arriveeValide && $departValide && $depart <= $arrivee) {
            $erreurs[] = "La date de départ doit être strictement après l'arrivée.";
        }

        return [
            'valide' => empty($erreurs),
            'erreurs' => $erreurs
        ];
    }

    //Vérifie si le nombre de personnes respecte
    public function validerCapacite(
        int $adultes,
        int $enfants,
        int $capacite
    ): array {

        $erreurs = [];

        // Vérifier les valeurs
        if ($adultes < 0 || $enfants < 0 || $capacite < 0) {
            $erreurs[] = "Les nombres ne peuvent pas être négatifs.";
        } else {

            // Calcul des places occupées
            $placesOccupees = $adultes + (int) ceil($enfants / 2);

            // Comparer avec la capacité du bungalow
            if ($placesOccupees > $capacite) {
                $erreurs[] = "La capacité du bungalow est dépassée.";
            }
        }

        return [
            'valide' => empty($erreurs),
            'erreurs' => $erreurs
        ];
    }

}
