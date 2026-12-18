<?php
declare(strict_types=1);

// Jeux d'essai de la remise de longue durée (N2.6), avec des listes de nuits écrites à la main.
// Lancer depuis le dossier du projet : php tests/test-remises.php

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Remises;

// Exemple A : Vanille 4 -> 7 février 2027, 3 nuits
$troisNuits = ['2027-02-04', '2027-02-05', '2027-02-06'];

// 6 nuits : juste en dessous du seuil de 7
$sixNuits = ['2027-02-08', '2027-02-09', '2027-02-10', '2027-02-11', '2027-02-12', '2027-02-13'];

// Exemple B : Vanille 8 -> 15 février 2027, 7 nuits
$septNuits = ['2027-02-08', '2027-02-09', '2027-02-10', '2027-02-11', '2027-02-12', '2027-02-13', '2027-02-14'];

// 13 nuits : juste en dessous du seuil de 14
$treizeNuits = [
    '2027-03-01', '2027-03-02', '2027-03-03', '2027-03-04', '2027-03-05', '2027-03-06', '2027-03-07',
    '2027-03-08', '2027-03-09', '2027-03-10', '2027-03-11', '2027-03-12', '2027-03-13',
];

// Exemple F : Baobab 1er -> 15 mars 2027, 14 nuits
$quatorzeNuits = [
    '2027-03-01', '2027-03-02', '2027-03-03', '2027-03-04', '2027-03-05', '2027-03-06', '2027-03-07',
    '2027-03-08', '2027-03-09', '2027-03-10', '2027-03-11', '2027-03-12', '2027-03-13', '2027-03-14',
];

// liste de nuits, pourcentage attendu, explication
$cas = [
    [$troisNuits, 0, '3 nuits (exemple A) : aucune remise'],
    [$sixNuits, 0, '6 nuits : aucune remise'],
    [$septNuits, 10, '7 nuits (exemple B) : 10 %'],
    [$treizeNuits, 10, '13 nuits : 10 %'],
    [$quatorzeNuits, 15, '14 nuits (exemple F) : 15 %'],
];

$reussis = 0;
for ($i = 0; $i < count($cas); $i++) {
    $nuits = $cas[$i][0];
    $attendu = $cas[$i][1];
    $texte = $cas[$i][2];

    $obtenu = Remises::pourcentageDuree($nuits);
    if ($obtenu === $attendu) {
        echo "OK     ", $texte, "\n";
        $reussis++;
    } else {
        echo "ERREUR ", $texte, " (obtenu : ", $obtenu, " %)\n";
    }
}

echo "\n", $reussis, " / ", count($cas), " essais réussis\n";
