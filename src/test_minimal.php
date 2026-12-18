<?php
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Dates;
use Bungalows\SejourMinimal;

$cas = [
    // [arrivée, départ, attendu]
    ['2027-12-23', '2027-12-25', 5],  // contient la nuit du 24 déc.
    ['2027-12-31', '2028-01-01', 5],  // nuit du 31 déc.
    ['2028-01-01', '2028-01-02', 5],  // nuit du 1er janv. (borne incluse)
    ['2027-12-23', '2027-12-24', 3],  // seule la nuit du 23 : haute, hors fêtes
    ['2028-01-02', '2028-01-03', 3],  // 2 janv. : haute jusqu'au 5
    ['2027-08-10', '2027-08-11', 3],  // haute saison
    ['2027-07-14', '2027-07-16', 3],  // une nuit (le 15) est haute
    ['2027-06-10', '2027-06-11', 1],  // moyenne
    ['2027-03-10', '2027-03-11', 1],  // basse
];
foreach ($cas as [$a, $d, $attendu]) {
    $obtenu = SejourMinimal::nuitsMinimales(Dates::nuits($a, $d));
    echo "$a -> $d : $obtenu ", ($obtenu === $attendu ? 'OK' : "ERREUR (attendu $attendu)"), "\n";
}