<?php
declare(strict_types=1);

/**
 * Preuve de concurrence (R15).
 * Lancement : php concurrence.php
 *
 * (a) sans verrou : deux connexions vérifient avant d'insérer -> double réservation ;
 * (b) avec BEGIN IMMEDIATE : la deuxième demande est bloquée, puis refusée.
 */

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Disponibilite;
use Bungalows\Reservation;

// Base temporaire : on ne touche pas aux données de l'application.
$chemin = tempnam(sys_get_temp_dir(), 'bungalows-concurrence-');
if ($chemin === false) {
    fwrite(STDERR, "Impossible de créer la base temporaire.\n");
    exit(1);
}

// Prépare le schéma, les vues et les données de démonstration.
$preparation = new PDO('sqlite:' . $chemin);
$preparation->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$preparation->exec(file_get_contents(__DIR__ . '/schema.sql'));
$preparation->exec(file_get_contents(__DIR__ . '/data1.sql'));
$preparation->exec(file_get_contents(__DIR__ . '/data2.sql'));
$preparation->exec(file_get_contents(__DIR__ . '/seed.sql'));
$preparation = null;

/** Ouvre une connexion sur la base de test. */
function connexion(string $chemin): PDO
{
    $db = new PDO('sqlite:' . $chemin);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->exec('PRAGMA foreign_keys = ON');
    $db->exec('PRAGMA busy_timeout = 0'); // échouer tout de suite si la base est verrouillée
    return $db;
}

/** Insertion « naïve », sans transaction ni verrou. */
function inserer(PDO $db, int $bungalow, string $arrivee, string $depart, string $client): void
{
    $requete = $db->prepare(
        "INSERT INTO reservation
            (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
             statut, net, taxe, verse, cree_le)
         VALUES (:b, :nom, 'test@exemple.mg', :a, :d, 2, 0, 'CONFIRMEE', 0, 0, 0, '2026-12-18')"
    );
    $requete->execute([':b' => $bungalow, ':nom' => $client, ':a' => $arrivee, ':d' => $depart]);
}

/** Compte les réservations confirmées pour un séjour. */
function compter(PDO $db, int $bungalow, string $arrivee, string $depart): int
{
    $requete = $db->prepare(
        "SELECT COUNT(*) FROM reservation
         WHERE id_bungalow = :b AND arrivee = :a AND depart = :d AND statut = 'CONFIRMEE'"
    );
    $requete->execute([':b' => $bungalow, ':a' => $arrivee, ':d' => $depart]);
    return (int) $requete->fetchColumn();
}

$db1 = connexion($chemin);
$db2 = connexion($chemin);

// ---------------------------------------------------------------------------
// (a) Sans verrou : les deux vérifient avant que la première n'insère.
// ---------------------------------------------------------------------------
$bungalow = 1;
$arrivee = '2028-01-10';
$depart = '2028-01-12';

echo "a) Sans verrou\n";
$libre1 = (new Disponibilite($db1))->estLibre($bungalow, $arrivee, $depart);
$libre2 = (new Disponibilite($db2))->estLibre($bungalow, $arrivee, $depart);
echo '  connexion 1 : libre = ', $libre1 ? 'oui' : 'non', "\n";
echo '  connexion 2 : libre = ', $libre2 ? 'oui' : 'non', "\n";

// Les deux ont conclu « libre », puis chacune insère.
inserer($db1, $bungalow, $arrivee, $depart, 'Client 1');
inserer($db2, $bungalow, $arrivee, $depart, 'Client 2');

echo '  réservations enregistrées pour ce séjour : ', compter($db1, $bungalow, $arrivee, $depart), "\n";
echo "  => double réservation : le verrou manquait\n\n";

// ---------------------------------------------------------------------------
// (b) Avec verrou : la première tient la transaction, la seconde est bloquée.
// ---------------------------------------------------------------------------
$bungalow = 1;
$arrivee = '2028-02-10';
$depart = '2028-02-12';

echo "b) Avec verrou (BEGIN IMMEDIATE)\n";

// Connexion 1 : réservation en cours, pas encore validée.
$db1->exec('BEGIN IMMEDIATE');
inserer($db1, $bungalow, $arrivee, $depart, 'Client 1');

// Connexion 2 : la méthode protégée tente BEGIN IMMEDIATE -> verrou.
$reservation2 = new Reservation($db2);
$demande = [
    'id_bungalow' => $bungalow,
    'nom_client' => 'Client 2',
    'email' => 'client2@exemple.mg',
    'arrivee' => $arrivee,
    'depart' => $depart,
    'adultes' => 2,
    'enfants' => 0,
];

try {
    $reservation2->reserver($demande, '2026-12-18');
    echo "  deuxième demande : acceptée (inattendu)\n";
} catch (PDOException $e) {
    echo '  deuxième demande bloquée pendant la première : ', $e->getMessage(), "\n";
}

// La première termine.
$db1->exec('COMMIT');

// La seconde réessaie : la place est maintenant prise.
$resultat = $reservation2->reserver($demande, '2026-12-18');
echo '  après le COMMIT, deuxième demande : ',
    $resultat['erreurs'] === []
        ? "acceptée (inattendu)\n"
        : 'refusée (' . implode(' ', $resultat['erreurs']) . ")\n";

// Nettoyage.
$db1 = null;
$db2 = null;
@unlink($chemin);
