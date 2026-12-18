<?php
declare(strict_types=1);

// Jeux d'essai de la taxe de séjour et de l'acompte (N2.9).
// Lancer depuis le dossier du projet : php tests/test-taxe-acompte.php

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Devis;

$reussis = 0;
$total = 0;

// 1. Taxe : adultes, nombre de nuits, taxe attendue, explication
$casTaxe = [
    [2, 3, 12000, 'Exemple A : 2 adultes, 3 nuits : 12 000'],
    [2, 7, 28000, 'Exemple B : 2 adultes, 7 nuits : 28 000'],
    [3, 5, 30000, 'Exemple D : 3 adultes (+1 enfant exonéré), 5 nuits : 30 000'],
    [2, 14, 28000, 'Exemple F : 2 adultes, 14 nuits : seulement 7 nuits taxées : 28 000'],
    [2, 10, 28000, 'Exemple G : 2 adultes, 10 nuits : 28 000'],
    [2, 6, 24000, 'Exemple H : 2 adultes (+2 enfants exonérés), 6 nuits : 24 000'],
];

for ($i = 0; $i < count($casTaxe); $i++) {
    $adultes = $casTaxe[$i][0];
    $nuits = $casTaxe[$i][1];
    $attendu = $casTaxe[$i][2];
    $texte = $casTaxe[$i][3];

    $total++;
    $obtenu = Devis::taxe($adultes, $nuits);
    if ($obtenu === $attendu) {
        echo "OK     ", $texte, "\n";
        $reussis++;
    } else {
        echo "ERREUR ", $texte, " (obtenu : ", $obtenu, ")\n";
    }
}

// 2. Acompte : net, arrivée, date du jour, acompte attendu, explication
$casAcompte = [
    [612000, '2027-02-04', '2026-12-18', 184000, 'Exemple A : 30 % de 612 000 = 183 600 -> 184 000'],
    [1198800, '2027-02-08', '2026-12-18', 360000, 'Exemple B : 30 % de 1 198 800 = 359 640 -> 360 000'],
    [861120, '2027-02-08', '2026-12-18', 259000, 'Exemple D : 30 % de 861 120 = 258 336 -> 259 000'],
    [889200, '2027-02-08', '2026-12-18', 267000, 'Exemple D2 : 30 % de 889 200 = 266 760 -> 267 000'],
    [1350000, '2027-07-13', '2026-12-18', 405000, 'Exemple E : 30 % de 1 350 000 = 405 000 tout rond'],
    [3145000, '2027-03-01', '2026-12-18', 944000, 'Exemple F : 30 % de 3 145 000 = 943 500 -> 944 000'],
    [2340000, '2027-03-01', '2027-02-26', 2340000, 'Exemple G : arrivée dans 3 jours : net entier'],
    [1728000, '2027-12-28', '2026-12-18', 519000, 'Exemple H : 30 % de 1 728 000 = 518 400 -> 519 000'],
    [500000, '2027-01-25', '2027-01-18', 150000, 'Arrivée dans 7 jours pile : 30 % normal'],
    [500000, '2027-01-24', '2027-01-18', 500000, 'Arrivée dans 6 jours : net entier'],
    [500, '2027-03-01', '2026-12-18', 500, 'Net de 500 : 1 000 dépasse le net, plafonné à 500'],
];

for ($i = 0; $i < count($casAcompte); $i++) {
    $net = $casAcompte[$i][0];
    $arrivee = $casAcompte[$i][1];
    $jour = $casAcompte[$i][2];
    $attendu = $casAcompte[$i][3];
    $texte = $casAcompte[$i][4];

    $total++;
    $obtenu = Devis::acompte($net, $arrivee, $jour);
    if ($obtenu === $attendu) {
        echo "OK     ", $texte, "\n";
        $reussis++;
    } else {
        echo "ERREUR ", $texte, " (obtenu : ", $obtenu, ")\n";
    }
}

echo "\n", $reussis, " / ", $total, " essais réussis\n";
