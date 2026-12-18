<?php
declare(strict_types=1);

// Preuve de concurrence (N3.8, R15).
// Lancer depuis le dossier du projet : php concurrence.php
//
// Deux connexions SQLite ouvertes sur le MÊME fichier jouent deux clients qui réservent
// le même bungalow aux mêmes dates, en même temps. Les étapes des deux clients sont
// entrelacées à la main, dans l'ordre exact où elles se produiraient sur un vrai serveur.

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Disponibilite;
use Bungalows\Reservation;

$racine = __DIR__;
$fichier = "$racine/data/concurrence.sqlite";   // base de test, séparée de celle de l'application

/** Recrée une base neuve (schéma + données de démonstration) dans le fichier de test. */
function baseNeuve(string $fichier, string $racine): void
{
    if (file_exists($fichier)) {
        unlink($fichier);
    }
    $db = new PDO("sqlite:$fichier");
    $db->exec(file_get_contents("$racine/schema.sql"));
    $db->exec(file_get_contents("$racine/seed.sql"));
}

/** Ouvre une connexion au fichier. Délai d'attente d'1 seconde si la base est verrouillée. */
function connexion(string $fichier): PDO
{
    $db = new PDO("sqlite:$fichier");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->setAttribute(PDO::ATTR_TIMEOUT, 1);
    return $db;
}

/** Insère une réservation pour le séjour de test, sans aucune vérification. */
function inserer(PDO $db, string $client): void
{
    $sql = "INSERT INTO reservation
                (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
                 statut, net, taxe, verse, cree_le)
            VALUES (2, ?, ?, '2027-08-10', '2027-08-15', 2, 0, 'CONFIRMEE', 1458000, 20000, 438000, '2026-12-18')";
    $requete = $db->prepare($sql);
    $requete->execute([$client, "$client@exemple.mg"]);
}

/** Nombre de réservations confirmées sur Vanille du 10 au 15 août 2027. */
function reservationsDuSejour(PDO $db): int
{
    $sql = "SELECT COUNT(*) FROM reservation
             WHERE id_bungalow = 2 AND arrivee = '2027-08-10' AND depart = '2027-08-15'
               AND statut = 'CONFIRMEE'";
    return (int) $db->query($sql)->fetchColumn();
}

echo "Séjour demandé par les deux clients : Vanille, 10 -> 15 août 2027\n";

// ---------------------------------------------------------------------------
// (a) SANS VERROU : vérifier puis insérer, en deux étapes séparées
// ---------------------------------------------------------------------------
echo "\n(a) Sans verrou\n";
baseNeuve($fichier, $racine);
$client1 = connexion($fichier);
$client2 = connexion($fichier);

$libre1 = (new Disponibilite($client1))->estLibre(2, '2027-08-10', '2027-08-15');
echo "  1. Client 1 vérifie : ";
if ($libre1) { echo "libre\n"; } else { echo "occupé\n"; }

$libre2 = (new Disponibilite($client2))->estLibre(2, '2027-08-10', '2027-08-15');
echo "  2. Client 2 vérifie : ";
if ($libre2) { echo "libre (le client 1 n'a encore rien inséré)\n"; } else { echo "occupé\n"; }

if ($libre1) {
    inserer($client1, 'client1');
    echo "  3. Client 1 insère sa réservation\n";
}
if ($libre2) {
    inserer($client2, 'client2');
    echo "  4. Client 2 insère sa réservation\n";
}

$nombre = reservationsDuSejour($client1);
echo "  Résultat : ", $nombre, " réservations confirmées pour le même séjour";
if ($nombre > 1) {
    echo " -> DOUBLE RÉSERVATION\n";
} else {
    echo "\n";
}

// ---------------------------------------------------------------------------
// (b) AVEC LA MÉTHODE PROTÉGÉE : BEGIN IMMEDIATE avant la vérification
// ---------------------------------------------------------------------------
echo "\n(b) Avec Reservation::enregistrer (BEGIN IMMEDIATE)\n";
baseNeuve($fichier, $racine);
$client1 = connexion($fichier);
$client2 = connexion($fichier);

$demande = [
    'id_bungalow' => 2,
    'nom_client' => 'Client 2',
    'email' => 'client2@exemple.mg',
    'arrivee' => '2027-08-10',
    'depart' => '2027-08-15',
    'adultes' => 2,
    'enfants' => 0,
    'net' => 1458000,
    'taxe' => 20000,
    'verse' => 438000,
];

// Le client 1 fait les mêmes étapes que Reservation::enregistrer, mais on l'arrête
// juste avant le COMMIT, pour que sa réservation soit « en cours ».
$client1->exec("BEGIN IMMEDIATE");
echo "  1. Client 1 : BEGIN IMMEDIATE (il prend le verrou d'écriture)\n";
$libre1 = (new Disponibilite($client1))->estLibre(2, '2027-08-10', '2027-08-15');
if ($libre1) {
    inserer($client1, 'client1');
    echo "  2. Client 1 vérifie (libre) et insère, mais n'a pas encore fait COMMIT\n";
}

// Le client 2 essaie de réserver pendant ce temps avec la méthode protégée
echo "  3. Client 2 appelle Reservation::enregistrer pendant que le client 1 est en cours\n";
try {
    Reservation::enregistrer($client2, $demande, '2026-12-18');
    echo "     -> accepté (ce ne devrait pas arriver)\n";
} catch (PDOException $e) {
    echo "     -> bloqué : ", $e->getMessage(), "\n";
    echo "        Son BEGIN IMMEDIATE attend le verrou, ne l'obtient pas : il ne vérifie ni n'insère rien.\n";
}

$client1->exec("COMMIT");
echo "  4. Client 1 : COMMIT (le verrou est libéré)\n";

// Le client 2 réessaie : il obtient le verrou, mais voit maintenant la réservation du client 1
$id = Reservation::enregistrer($client2, $demande, '2026-12-18');
echo "  5. Client 2 réessaie : ";
if ($id === 0) {
    echo "refusé, le bungalow n'est plus libre\n";
} else {
    echo "accepté (n° ", $id, ") : ce ne devrait pas arriver\n";
}

$nombre = reservationsDuSejour($client1);
echo "  Résultat : ", $nombre, " réservation confirmée pour le séjour";
if ($nombre === 1) {
    echo " -> pas de double réservation\n";
} else {
    echo " -> ERREUR\n";
}

// Nettoyage : on ferme les connexions et on supprime la base de test
$client1 = null;
$client2 = null;
unlink($fichier);
