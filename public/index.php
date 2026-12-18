<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Dates;
use Bungalows\Devis;
use Bungalows\Disponibilite;
use Bungalows\ProchaineArrivee;
use Bungalows\Reservation;
use Bungalows\Tarif;
use Bungalows\Annulation;
use Bungalows\Validation;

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
        'prochaineArrivee' => null,
        'recherche' => null,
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

/** Lit les champs du formulaire « prochaine arrivée libre » (POST ou URL). */
function rechercheProchaineArrivee(): array
{
    $data = Flight::request()->data;
    $query = Flight::request()->query;

    return [
        'bungalowId' => (int) ($data->bungalowId ?? $query->bungalowId ?? $data->id_bungalow ?? $query->id_bungalow ?? 1),
        'nbNuits' => (int) ($data->nbNuits ?? $query->nbNuits ?? 1),
        'debutRecherche' => (string) ($data->debutRecherche ?? $query->debutRecherche ?? jourDuFormulaire()),
    ];
}

Flight::route('GET /', fn () => page());

Flight::route('POST /devis', function (): void {
    $demande = demande();
    $dateDuJour = jourDuFormulaire();
    $saisie = $demande + ['jour' => $dateDuJour];

    $db = Base::ouvrir();
    $requete = $db->prepare('SELECT * FROM bungalow WHERE id = :id');
    $requete->bindValue(':id', (int) $demande['id_bungalow'], PDO::PARAM_INT);
    $requete->execute();
    $bungalow = $requete->fetch();

    if ($bungalow === false) {
        page([
            'saisie' => $saisie,
            'resultat' => [
                'erreurs' => ['Bungalow introuvable.'],
                'lignes' => [],
                'detail' => [],
                'reservable' => false,
            ],
        ]);
        return;
    }

    // 1) Validation (R1, R3, R4)
    $erreurs = Validation::verifier($demande, $dateDuJour, (int) $bungalow['capacite']);

    // 2) Disponibilité (R2)
    $disponibilite = new Disponibilite($db);
    if (empty($erreurs) && !$disponibilite->estLibre((int) $demande['id_bungalow'], $demande['arrivee'], $demande['depart'])) {
        $erreurs[] = 'Ce bungalow est déjà occupé ou fermé sur cette période.';
    }

    // 3) Séjour minimal (R7)
    if (empty($erreurs)) {
        $nbNuits = Dates::ecartJours($demande['arrivee'], $demande['depart']);
        $minimum = Tarif::sejourMinimal($demande['arrivee'], $demande['depart']);
        if ($nbNuits < $minimum) {
            $erreurs[] = 'Séjour trop court : minimum ' . $minimum . ' nuit(s) pour cette période.';
        }
    }

    // 4) Devis + affichage
    if (!empty($erreurs)) {
        page([
            'saisie' => $saisie,
            'resultat' => [
                'erreurs' => $erreurs,
                'lignes' => [],
                'detail' => [],
                'reservable' => false,
            ],
        ]);
        return;
    }

    $resultat = Devis::calculer($demande + ['bungalowId' => (int) $demande['id_bungalow']], $dateDuJour, $db);
    page(['saisie' => $saisie, 'resultat' => $resultat]);
});


// Niveau 3 : enregistrement sûr (R15). Contrôles + devis + insertion
// se font dans une seule transaction BEGIN IMMEDIATE.
Flight::route('POST /reserver', function (): void {
    $demande = demande();
    $dateDuJour = jourDuFormulaire();
    $saisie = $demande + ['jour' => $dateDuJour];

    $db = Base::ouvrir();
    $reservation = new Reservation($db);

    try {
        $resultat = $reservation->reserver($demande, $dateDuJour);
    } catch (Throwable $e) {
        page([
            'saisie' => $saisie,
            'resultat' => [
                'erreurs' => ['La réservation a échoué : ' . $e->getMessage()],
                'lignes' => [],
                'detail' => [],
                'reservable' => false,
            ],
        ]);
        return;
    }

    if ($resultat['erreurs'] !== []) {
        page([
            'saisie' => $saisie,
            'resultat' => [
                'erreurs' => $resultat['erreurs'],
                'lignes' => [],
                'detail' => [],
                'reservable' => false,
            ],
        ]);
        return;
    }

    $devis = $resultat['devis'];
    $devis['reservable'] = false; // ne plus reproposer le bouton « Réserver »

    page([
        'saisie' => $saisie,
        'resultat' => $devis,
        'message' => [
            'type' => 'ok',
            'texte' => 'Réservation n° ' . $resultat['id'] . ' enregistrée. Acompte versé : ' . $devis['acompte'] . ' Ar.',
        ],
    ]);
});


Flight::route('POST /annuler/@id', function (string $id): void {
    $dateAnnulation = jourDuFormulaire();
    $resultat = Annulation::annuler((int) $id, $dateAnnulation);

    page([
        'message' => [
            'type' => $resultat['ok'] ? 'ok' : 'erreur',
            'texte' => $resultat['message'],
        ],
    ]);
});


// Bonus A : prochaine arrivée libre.
// GET pour ouvrir la page directement, POST pour utiliser le formulaire.
Flight::route('GET|POST /prochaine-arrivee', function (): void {
    $recherche = rechercheProchaineArrivee();
    $db = Base::ouvrir();

    $arrivee = ProchaineArrivee::chercher(
        $recherche['bungalowId'],
        $recherche['nbNuits'],
        $recherche['debutRecherche'],
        $db
    );

    page([
        'prochaineArrivee' => $arrivee,
        'recherche' => $recherche,
    ]);
});


Flight::start();

