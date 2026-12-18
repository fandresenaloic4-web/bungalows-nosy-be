<?php
declare(strict_types=1);

/**
 * Petit script de test de la disponibilité (R2).
 * Lancement : php test-disponibilite.php
 */

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Model\Disponibilite;

// Base neuve en mémoire : schéma + vues (data1.sql), puis les données de démonstration.
$db = Base::enMemoire();
$db->exec(file_get_contents(__DIR__ . '/seed.sql'));

$disponibilite = new Disponibilite($db);

/**
 * Exécute un cas et affiche OK ou ÉCHEC.
 *
 * @param int|null $ignorer Réservation à ignorer (facultatif)
 */
function verifier(
    Disponibilite $disponibilite,
    string $libelle,
    int $bungalow,
    string $arrivee,
    string $depart,
    bool $attendu,
    ?int $ignorer = null
): bool {
    $obtenu = $disponibilite->estLibre($bungalow, $arrivee, $depart, $ignorer);
    $ok = $obtenu === $attendu;

    printf(
        "%s %s (attendu : %s, obtenu : %s)\n",
        $ok ? 'OK   ' : 'ÉCHEC',
        $libelle,
        $attendu ? 'libre' : 'occupé',
        $obtenu ? 'libre' : 'occupé'
    );

    return $ok;
}

$reussis = 0;
$total = 0;

// Cas de base : [libellé, bungalow, arrivée, départ, résultat attendu]
$cas = [
    ['Ylang 14→16 janvier 2027 : occupé (séjour de Rasoa)', 1, '2027-01-14', '2027-01-16', false],
    ['Ylang 13→15 janvier 2027 : occupé', 1, '2027-01-13', '2027-01-15', false],
    ['Ylang 12→16 janvier 2027 : occupé', 1, '2027-01-12', '2027-01-16', false],
    ['Ylang 16→18 janvier 2027 : libre (arrivée le jour d\'un départ)', 1, '2027-01-16', '2027-01-18', true],
    ['Vanille 2→4 mars 2027 : occupé (fermeture)', 2, '2027-03-02', '2027-03-04', false],
    ['Vanille 27 février→1er mars 2027 : libre (départ le jour de la fermeture)', 2, '2027-02-27', '2027-03-01', true],
    ['Vanille 8→10 mars 2027 : libre (arrivée le jour de la réouverture)', 2, '2027-03-08', '2027-03-10', true],
];

foreach ($cas as [$libelle, $bungalow, $arrivee, $depart, $attendu]) {
    $total++;
    if (verifier($disponibilite, $libelle, $bungalow, $arrivee, $depart, $attendu)) {
        $reussis++;
    }
}

// Cas avec $ignorerReservationId : on retrouve la réservation de Rasoa (Ylang, 14 → 16 janvier).
$idRasoa = (int) $db->query(
    "SELECT id FROM reservation
     WHERE id_bungalow = 1 AND arrivee = '2027-01-14' AND depart = '2027-01-16'"
)->fetchColumn();

$total++;
if (verifier(
    $disponibilite,
    'Ylang 14→16 janvier 2027 en ignorant la réservation de Rasoa : libre',
    1,
    '2027-01-14',
    '2027-01-16',
    true,
    $idRasoa
)) {
    $reussis++;
}

printf("\n%d/%d cas réussis\n", $reussis, $total);
exit($reussis === $total ? 0 : 1);
