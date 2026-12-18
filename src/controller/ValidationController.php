<?php

declare(strict_types=1);

namespace Bungalows\controller;

require_once __DIR__ . '/../model/Validation.php';

use Bungalows\model\Validation;

class ValidationController
{
    private Validation $validation;

    public function __construct()
    {
        $this->validation = new Validation();
    }

    /**
     * Vérifie les dates (R1). Attend POST: arrivee, depart, jour (date du jour simulation).
     */
    public function verifier(): void
    {
        $arrivee = $_POST['arrivee'] ?? '';
        $depart = $_POST['depart'] ?? '';
        $dateJour = $_POST['jour'] ?? date('Y-m-d');

        $resultat = $this->validation->validerDates($arrivee, $depart, $dateJour);

        if (!$resultat['valide']) {
            foreach ($resultat['erreurs'] as $erreur) {
                echo $erreur . "<br>";
            }
            return;
        }

        echo "Les dates sont valides.";
    }

    /**
     * Vérifie la capacité (R3). Attend POST: adultes, enfants, capacite.
     */
    public function verifierCapacite(): void
    {
        $adultes = filter_var($_POST['adultes'] ?? null, FILTER_VALIDATE_INT);
        $enfants = filter_var($_POST['enfants'] ?? null, FILTER_VALIDATE_INT);
        $capacite = filter_var($_POST['capacite'] ?? null, FILTER_VALIDATE_INT);

        header('Content-Type: application/json');

        if ($adultes === false || $adultes === null || $enfants === false || $enfants === null || $capacite === false || $capacite === null) {
            echo json_encode([
                'valide' => false,
                'erreurs' => ["Les nombres d'adultes, d'enfants et la capacité sont obligatoires et doivent être des entiers."],
            ]);
            return;
        }

        $resultat = $this->validation->validerCapacite($adultes, $enfants, $capacite);

        echo json_encode($resultat);
    }

    /**
     * Vérifie la demande complète pour R1, R3, R4.
     * Attend POST: arrivee, depart, jour, adultes, enfants, capacite.
     */
    public function verifierDuree(): array
    {
        $arrivee = $_POST['arrivee'] ?? '';
        $depart = $_POST['depart'] ?? '';
        $dateJour = $_POST['jour'] ?? date('Y-m-d');

        $adultes = filter_var($_POST['adultes'] ?? null, FILTER_VALIDATE_INT);
        $enfants = filter_var($_POST['enfants'] ?? null, FILTER_VALIDATE_INT);
        $capacite = filter_var($_POST['capacite'] ?? null, FILTER_VALIDATE_INT);

        $erreurs = [];

        if ($adultes === false || $adultes === null || $enfants === false || $enfants === null || $capacite === false || $capacite === null) {
            $erreurs[] = "Les nombres d'adultes, d'enfants et la capacité sont obligatoires et doivent être des entiers.";
            return [
                'valide' => false,
                'erreurs' => $erreurs,
            ];
        }

        // R1 : dates valides, arrivée pas dans le passé, départ après arrivée
        $resultatDates = $this->validation->validerDates($arrivee, $depart, $dateJour);
        $erreurs = array_merge($erreurs, $resultatDates['erreurs']);

        // R4 : durée max 30 nuits (seulement si les dates sont valides)
        if ($resultatDates['valide']) {
            $resultatDuree = $this->validation->validerDuree($arrivee, $depart);
            $erreurs = array_merge($erreurs, $resultatDuree['erreurs']);
        }

        // R3 : capacité
        $resultatCapacite = $this->validation->validerCapacite($adultes, $enfants, $capacite);
        $erreurs = array_merge($erreurs, $resultatCapacite['erreurs']);

        // R4 : au moins un adulte
        $resultatAdultes = $this->validation->validerAdultes($adultes);
        $erreurs = array_merge($erreurs, $resultatAdultes['erreurs']);

        return [
            'valide' => empty($erreurs),
            'erreurs' => $erreurs,
        ];
    }
}
