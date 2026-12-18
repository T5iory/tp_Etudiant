<?php
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Annulation;

$cas = [
    // [net, versé, arrivée, annulation, pénalité, remboursement, resteDu]
    [456000, 137000, '2027-01-10', '2026-12-27', 0,       137000, 0],
    [456000, 137000, '2027-01-10', '2027-01-03', 136800,  200,    0],
    [456000, 137000, '2027-01-10', '2027-01-05', 319200,  0,      182200],
    // Haute saison (Vanille 10 -> 15 août 2027)
    [1458000, 438000, '2027-08-10', '2027-07-13', 0,        438000, 0],
    [1458000, 438000, '2027-08-10', '2027-07-28', 1020600,  0,      582600],
    [1458000, 438000, '2027-08-10', '2027-08-06', 1020600,  0,      582600],
    [1458000, 438000, '2027-08-10', '2027-08-07', 1458000,  0,      1020000],
    // Q5 : 13 jours avant, 14 juillet (moyenne) -> 30 %, 15 juillet (haute) -> 70 %
    [100000, 0, '2027-07-14', '2027-07-01', 30000, 0, 30000],
    [100000, 0, '2027-07-15', '2027-07-02', 70000, 0, 70000],
];

foreach ($cas as [$net, $verse, $arr, $jour, $pen, $remb, $reste]) {
    $r = Annulation::calculer($net, $verse, $arr, $jour);
    $ok = $r['penalite'] === $pen && $r['remboursement'] === $remb && $r['resteDu'] === $reste;
    echo "$arr annulé $jour (j={$r['jours']}) : pénalité {$r['penalite']}, remb. {$r['remboursement']}, reste {$r['resteDu']} ",
        $ok ? 'OK' : "ERREUR (attendu $pen / $remb / $reste)", "\n";
}