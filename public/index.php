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
use Bungalows\Remises;
use Bungalows\Reservation;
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

/**
 * POST /reserver (N3.7) : refait tous les contrôles et tout le devis (on ne fait pas confiance
 * aux champs cachés du formulaire), puis enregistre la réservation dans une transaction sûre (R15).
 * L'acompte est considéré comme versé (§2.4).
 */
Flight::route('POST /reserver', function () {
    $saisie = demande();
    $db = Base::ouvrir();
    $jour = jourDuFormulaire();

    // Bungalow choisi (null s'il n'existe pas)
    $req = $db->prepare('SELECT * FROM bungalow WHERE id = ?');
    $req->execute([$saisie['id_bungalow']]);
    $bungalow = $req->fetch();
    if ($bungalow === false) {
        $bungalow = null;
    }

    // 1. Mêmes contrôles que le devis : dates, durée, adulte, capacité, bungalow, disponibilité, séjour minimal
    $erreurs = Validation::erreurs($saisie, $bungalow, $jour, new Disponibilite($db));

    // Pour enregistrer, il faut savoir qui réserve
    if ($saisie['nom_client'] === '') {
        $erreurs[] = "Le nom du client est obligatoire pour réserver.";
    }
    if ($saisie['email'] === '') {
        $erreurs[] = "Le courriel est obligatoire pour réserver.";
    }

    if ($erreurs !== []) {
        page([
            'saisie' => $saisie,
            'resultat' => ['erreurs' => $erreurs, 'lignes' => [], 'detail' => [], 'reservable' => false],
            'message' => ['type' => 'erreur', 'texte' => "Réservation refusée."],
        ]);
        return;
    }

    // 2. Devis recalculé : nuits -> prix -> sous-total -> remise -> net -> taxe -> acompte
    $detail = Tarif::detailNuits((int) $bungalow['prix_base'], $saisie['arrivee'], $saisie['depart']);
    $nuits = [];
    $sousTotal = 0;
    for ($i = 0; $i < count($detail); $i++) {
        $nuits[] = $detail[$i][0];
        $sousTotal = $sousTotal + $detail[$i][1];
    }
    $remise = Remises::remiseRetenue($db, $saisie['email'], $nuits, $sousTotal, $jour);   // R8 à R10
    $net = $sousTotal - $remise['montant'];
    $taxe = Devis::taxe($saisie['adultes'], count($nuits));                                // R11
    $acompte = Devis::acompte($net, $saisie['arrivee'], $jour);                            // R12

    // 3. Enregistrement : vérification + insertion dans la même transaction BEGIN IMMEDIATE (R15)
    $donnees = $saisie;
    $donnees['net'] = $net;
    $donnees['taxe'] = $taxe;
    $donnees['verse'] = $acompte;   // acompte considéré comme versé
    $id = Reservation::enregistrer($db, $donnees, $jour);

    if ($id === 0) {
        // Un autre client a pris le bungalow entre le devis et la réservation
        page([
            'saisie' => $saisie,
            'resultat' => ['erreurs' => ["Le bungalow n'est plus disponible pour ces dates."], 'lignes' => [], 'detail' => [], 'reservable' => false],
            'message' => ['type' => 'erreur', 'texte' => "Réservation refusée."],
        ]);
        return;
    }

    $lignes = [];
    $lignes[] = ['Réservation n°', (string) $id];
    $lignes[] = ['Nombre de nuits', (string) count($nuits)];
    $lignes[] = ['Sous-total', $sousTotal];
    if ($remise['pourcentage'] > 0) {
        $lignes[] = ["Remise {$remise['type']} {$remise['pourcentage']} %", $remise['montant']];
    } else {
        $lignes[] = ['Remise', 0];
    }
    $lignes[] = ['Net', $net];
    $lignes[] = ['Taxe de séjour (sur place)', $taxe];
    $lignes[] = ['Total', $net + $taxe];
    $lignes[] = ['Acompte versé', $acompte];

    page([
        'saisie' => $saisie,
        'resultat' => ['erreurs' => [], 'lignes' => $lignes, 'detail' => $detail, 'reservable' => false],
        'message' => ['type' => 'ok', 'texte' => "Réservation enregistrée."],
    ]);
});


// N3.3 : annulation (suppression logique)
Flight::route('POST /annuler/@id', function ($id) {
    $message = Annulation::annuler(Base::ouvrir(), (int) $id, jourDuFormulaire());
    page(['message' => $message]);
});

Flight::start();
