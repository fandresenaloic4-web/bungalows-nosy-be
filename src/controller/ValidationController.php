
<?php

require_once __DIR__ . '/Validation.php';

class ValidationController
{
    public function verifier()
    {
        $validation = new Validation();

        $arrivee = $_POST['arrivee'] ?? '';
        $depart = $_POST['depart'] ?? '';

        $resultat = $validation->validerDates($arrivee, $depart);

        if (!$resultat['valide']) {
            foreach ($resultat['erreurs'] as $erreur) {
                echo $erreur . "<br>";
            }
            return;
        }

        echo "Les dates sont valides.";
    }
}
