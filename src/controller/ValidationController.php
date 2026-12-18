
<?php

require_once __DIR__ . '/Validation.php';

class ValidationController
{

    private Validation $validation;

    public function __construct()
    {
        $this->validation = new Validation();
    }

    public function verifier()
    {

        $arrivee = $_POST['arrivee'] ?? '';
        $depart = $_POST['depart'] ?? '';

        $resultat = $this->$validation->validerDates($arrivee, $depart);

        if (!$resultat['valide']) {
            foreach ($resultat['erreurs'] as $erreur) {
                echo $erreur . "<br>";
            }
            return;
        }

        echo "Les dates sont valides.";
    }

    public function verifierCapacite()
    {
        $adultes = (int) ($_POST['adultes'] ?? 0);
        $enfants = (int) ($_POST['enfants'] ?? 0);
        $capacite = (int) ($_POST['capacite'] ?? 0);

        $resultat = $this->validation->validerCapacite(
            $adultes,
            $enfants,
            $capacite
        );

        header('Content-Type: application/json');

        echo json_encode($resultat);
    }

    
}
