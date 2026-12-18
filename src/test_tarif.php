<?php
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Saison;
use Bungalows\Tarif;

// Saison (bornes incluses)
$saisons = [
    '2027-07-14' => 120, '2027-07-15' => 150, '2027-09-15' => 150,
    '2027-09-16' => 120, '2027-11-30' => 120, '2027-12-01' => 100,
    '2027-12-14' => 100, '2027-12-15' => 150, '2028-01-05' => 150,
    '2028-01-06' => 100, '2028-04-30' => 100, '2028-05-01' => 120,
];
foreach ($saisons as $date => $attendu) {
    $obtenu = Saison::coefficient($date);
    echo "Saison $date : $obtenu ", ($obtenu === $attendu ? 'OK' : "ERREUR (attendu $attendu)"), "\n";
}

// Prix d'une nuit
$prix = [
    [100000, '2027-03-10', 100000],  // mercredi, basse
    [100000, '2027-03-12', 120000],  // vendredi, basse
    [100000, '2027-03-13', 120000],  // samedi, basse
    [100000, '2027-03-14', 100000],  // dimanche, basse
    [100000, '2027-08-04', 150000],  // mercredi, haute
    [100000, '2027-08-06', 180000],  // vendredi, haute
    [3,      '2027-08-04', 5],       // 4,5 -> 5
    [3,      '2027-06-09', 4],       // 3,6 -> 4
];
foreach ($prix as [$base, $nuit, $attendu]) {
    $obtenu = Tarif::prixNuit($base, $nuit);
    echo "Prix $nuit : $obtenu ", ($obtenu === $attendu ? 'OK' : "ERREUR (attendu $attendu)"), "\n";
}

echo "\nDétail 2027-03-12 -> 2027-03-15 :\n";
print_r(Tarif::detailNuits(100000, '2027-03-12', '2027-03-15'));