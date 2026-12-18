<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Validation;
use Bungalows\Disponibilite;
use Bungalows\Tarif;
use Bungalows\SejourMinimal;
use Bungalows\Devis;
use Bungalows\Annulation;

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

Flight::route('POST /devis', function () {
    $saisie = demande();
    $db = Base::ouvrir();

    // Bungalow choisi (null s'il n'existe pas)
    $req = $db->prepare('SELECT * FROM bungalow WHERE id = ?');
    $req->execute([$saisie['id_bungalow']]);
    $bungalow = $req->fetch() ?: null;

    $jour = jourDuFormulaire();

    // Contrôles : dates, durée, adulte, capacité, bungalow, disponibilité, séjour minimal
    $erreurs = Validation::erreurs($saisie, $bungalow, $jour, new Disponibilite($db));

    $lignes = [];
    $detail = [];

    if ($erreurs === []) {
        $prixBase = (int) $bungalow['prix_base'];

        // Nuits et prix de chaque nuit (R6)
        $detail = Tarif::detailNuits($prixBase, $saisie['arrivee'], $saisie['depart']);
        $nbNuits = count($detail);
        $sousTotal = array_sum(array_column($detail, 1));

        $remise = 0;   

        $net = $sousTotal - $remise;
        $taxe = Devis::taxe($saisie['adultes'], $nbNuits);              // R11 (B)
        $total = $net + $taxe;
        $acompte = Devis::acompte($net, $saisie['arrivee'], $jour);     // R12 (B)

        $lignes[] = ['Statut', 'Demande acceptable'];
        $lignes[] = ['Nombre de nuits', (string) $nbNuits];   // string : pas formaté en Ar
        $lignes[] = ['Sous-total', $sousTotal];
        $lignes[] = ['Remise', $remise];
        $lignes[] = ['Net', $net];
        $lignes[] = ['Taxe de séjour', $taxe];
        $lignes[] = ['Total à payer', $total];
        $lignes[] = ['Acompte', $acompte];
    }

    page([
        'saisie'   => $saisie,
        'resultat' => [
            'erreurs'    => $erreurs,
            'lignes'     => $lignes,
            'detail'     => $detail,
            'reservable' => $erreurs === [],
        ],
    ]);
});


// N3.3 : annulation (suppression logique)
Flight::route('POST /annuler/@id', function ($id) {
    $message = Annulation::annuler(Base::ouvrir(), (int) $id, jourDuFormulaire());
    page(['message' => $message]);
});

Flight::start();
