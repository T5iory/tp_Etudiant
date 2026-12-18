<?php
require __DIR__ . '/../vendor/autoload.php';
use Bungalows\Saison;

$attendus = [
    '2027-07-14' => 120, '2027-07-15' => 150, '2027-09-15' => 150,
    '2027-09-16' => 120, '2027-11-30' => 120, '2027-12-01' => 100,
    '2027-12-14' => 100, '2027-12-15' => 150, '2028-01-05' => 150,
    '2028-01-06' => 100, '2028-04-30' => 100, '2028-05-01' => 120,
];
foreach ($attendus as $date => $attendu) {
    $obtenu = Saison::coefficient($date);
    echo $date, ' : ', $obtenu, ($obtenu === $attendu ? ' OK' : " ERREUR (attendu $attendu)"), "\n";
}