<?php
declare(strict_types=1);

// Jeux d'essai de la classe de réservation (N3.6), sur une base neuve en mémoire.
// Lancer depuis le dossier du projet : php tests/test-reservation.php

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Reservation;

$db = Base::enMemoire();
$db->exec(file_get_contents(__DIR__ . '/../seed.sql'));

$reussis = 0;
$total = 0;

/** Vrai si une transaction est encore ouverte : on essaie d'en ouvrir une nouvelle. */
function transactionOuverte(PDO $db): bool
{
    try {
        $db->exec("BEGIN");
    } catch (PDOException $e) {
        return true;    // "cannot start a transaction within a transaction"
    }
    $db->exec("ROLLBACK");
    return false;
}

function compterReservations(PDO $db): int
{
    return (int) $db->query("SELECT COUNT(*) FROM reservation")->fetchColumn();
}

function verifier(bool $condition, string $texte, int &$reussis, int &$total): void
{
    $total++;
    if ($condition) {
        echo "OK     ", $texte, "\n";
        $reussis++;
    } else {
        echo "ERREUR ", $texte, "\n";
    }
}

$demande = [
    'id_bungalow' => 2,
    'nom_client' => 'Client Test',
    'email' => '  Test@Exemple.MG ',
    'arrivee' => '2027-08-10',
    'depart' => '2027-08-15',
    'adultes' => 2,
    'enfants' => 0,
    'net' => 1458000,
    'taxe' => 20000,
    'verse' => 438000,
];

$avant = compterReservations($db);

// 1. Bungalow libre : la réservation est enregistrée
$id = Reservation::enregistrer($db, $demande, '2026-12-18');
verifier($id > 0, "Vanille 10 -> 15 août 2027 libre : réservation enregistrée", $reussis, $total);
verifier(compterReservations($db) === $avant + 1, "Une ligne de plus dans la table reservation", $reussis, $total);
verifier(transactionOuverte($db) === false, "Après le succès : transaction fermée (COMMIT)", $reussis, $total);

$requete = $db->prepare("SELECT * FROM reservation WHERE id = ?");
$requete->execute([$id]);
$ligne = $requete->fetch();
verifier($ligne['statut'] === 'CONFIRMEE' && (int) $ligne['net'] === 1458000 && (int) $ligne['taxe'] === 20000 && (int) $ligne['verse'] === 438000,
    "Statut CONFIRMEE, net, taxe et acompte versé enregistrés", $reussis, $total);
verifier($ligne['email'] === 'test@exemple.mg', "Courriel enregistré nettoyé", $reussis, $total);

// 2. Même séjour une seconde fois : refusé
$id2 = Reservation::enregistrer($db, $demande, '2026-12-18');
verifier($id2 === 0, "Même séjour réservé une seconde fois : refusé", $reussis, $total);
verifier(compterReservations($db) === $avant + 1, "Aucune ligne ajoutée par le refus", $reussis, $total);
verifier(transactionOuverte($db) === false, "Après le refus : transaction fermée (ROLLBACK)", $reussis, $total);

// 3. Erreur pendant l'insertion (0 adulte, refusé par le CHECK de la table) : exception, puis ROLLBACK
$mauvaise = $demande;
$mauvaise['arrivee'] = '2027-09-20';
$mauvaise['depart'] = '2027-09-22';
$mauvaise['adultes'] = 0;
$exception = false;
try {
    Reservation::enregistrer($db, $mauvaise, '2026-12-18');
} catch (PDOException $e) {
    $exception = true;
}
verifier($exception === true, "Insertion invalide : l'exception remonte", $reussis, $total);
verifier(compterReservations($db) === $avant + 1, "Aucune ligne ajoutée par l'insertion invalide", $reussis, $total);
verifier(transactionOuverte($db) === false, "Après l'exception : transaction fermée (ROLLBACK)", $reussis, $total);

// 4. Une réservation annulée ne bloque plus : on peut recréer le même séjour
$requete = $db->prepare("UPDATE reservation SET statut = 'ANNULEE' WHERE id = ?");
$requete->execute([$id]);
$id3 = Reservation::enregistrer($db, $demande, '2026-12-18');
verifier($id3 > 0, "Après annulation, le même séjour peut être réservé à nouveau", $reussis, $total);

echo "\n", $reussis, " / ", $total, " essais réussis\n";
