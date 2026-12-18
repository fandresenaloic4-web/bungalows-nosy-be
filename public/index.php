<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Dates;
use Bungalows\Model\Disponibilite;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn () => page());

// Niveau 1 : contrôle de la demande et disponibilité (R2).
// R1 complet, R3 et R4 sont à compléter par la personne A du binôme.
Flight::route('POST /devis', function () {
    $d = demande();
    $erreurs = [];

    // Garde minimale avant d'interroger la base : des dates exploitables.
    if (Dates::lire($d['arrivee']) === null || Dates::lire($d['depart']) === null) {
        $erreurs[] = 'Les dates doivent être de vraies dates au format AAAA-MM-JJ.';
    } elseif ($d['depart'] <= $d['arrivee']) {
        $erreurs[] = 'Le départ doit être après l\'arrivée.';
    }

    // R2 : le bungalow ne doit être ni réservé (CONFIRMEE) ni fermé sur la période.
    if ($erreurs === []) {
        $disponibilite = new Disponibilite();
        if (!$disponibilite->estLibre($d['id_bungalow'], $d['arrivee'], $d['depart'])) {
            $erreurs[] = 'Ce bungalow est déjà occupé ou fermé sur cette période.';
        }
    }

    page([
        'saisie' => $d,
        'resultat' => [
            'erreurs' => $erreurs,
            'lignes' => [],
            'detail' => [],
            'reservable' => $erreurs === [],
        ],
        'message' => $erreurs === []
            ? ['type' => 'ok', 'texte' => 'Demande acceptable.']
            : ['type' => 'erreur', 'texte' => 'La demande ne peut pas être acceptée.'],
    ]);
});

// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
//   POST /reserver       enregistre la réservation
//   POST /annuler/@id    annule une réservation

Flight::start();
