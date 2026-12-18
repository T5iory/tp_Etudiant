<?php
declare(strict_types=1);

// Jeux d'essai du choix de la remise et de l'arrondi (N2.8), sur une base neuve en mémoire.
// Lancer depuis le dossier du projet : php tests/test-remise-retenue.php

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Remises;

$db = Base::enMemoire();
$db->exec(file_get_contents(__DIR__ . '/../seed.sql'));

$reussis = 0;
$total = 0;

// 1. Arrondi à l'ariary le plus proche : sous-total, pourcentage, montant attendu, explication
$casArrondi = [
    [1332000, 10, 133200, '1 332 000 x 10 % = 133 200'],
    [936000, 8, 74880, '936 000 x 8 % = 74 880'],
    [15, 10, 2, '15 x 10 % = 1,5 : arrondi vers le haut à 2'],
    [14, 10, 1, '14 x 10 % = 1,4 : arrondi à 1'],
    [500000, 0, 0, 'Pourcentage 0 : montant 0'],
];

for ($i = 0; $i < count($casArrondi); $i++) {
    $sousTotal = $casArrondi[$i][0];
    $pourcentage = $casArrondi[$i][1];
    $attendu = $casArrondi[$i][2];
    $texte = $casArrondi[$i][3];

    $total++;
    $obtenu = Remises::montant($sousTotal, $pourcentage);
    if ($obtenu === $attendu) {
        echo "OK     ", $texte, "\n";
        $reussis++;
    } else {
        echo "ERREUR ", $texte, " (obtenu : ", $obtenu, ")\n";
    }
}

// 2. Remise retenue, exemples du sujet (§4), nuits écrites à la main
$nuitsB = ['2027-02-08', '2027-02-09', '2027-02-10', '2027-02-11', '2027-02-12', '2027-02-13', '2027-02-14'];
$nuitsD = ['2027-02-08', '2027-02-09', '2027-02-10', '2027-02-11', '2027-02-12'];
$nuitsE = ['2027-07-13', '2027-07-14', '2027-07-15', '2027-07-16', '2027-07-17'];
$nuitsF = [
    '2027-03-01', '2027-03-02', '2027-03-03', '2027-03-04', '2027-03-05', '2027-03-06', '2027-03-07',
    '2027-03-08', '2027-03-09', '2027-03-10', '2027-03-11', '2027-03-12', '2027-03-13', '2027-03-14',
];
$nuitsG = [
    '2027-03-01', '2027-03-02', '2027-03-03', '2027-03-04', '2027-03-05',
    '2027-03-06', '2027-03-07', '2027-03-08', '2027-03-09', '2027-03-10',
];

// courriel, nuits, sous-total, date du jour, type attendu, pourcentage attendu, montant attendu, explication
$casRemise = [
    ['inconnu@exemple.mg', $nuitsB, 1332000, '2026-12-18', 'longue durée', 10, 133200, 'Exemple B : longue durée 10 % : 133 200'],
    ['faly@exemple.mg', $nuitsB, 1332000, '2026-12-18', 'longue durée', 10, 133200, 'Exemple C : 10 % plus fort que la fidélité 8 %'],
    ['faly@exemple.mg', $nuitsD, 936000, '2026-12-18', 'fidélité', 8, 74880, 'Exemple D : fidélité 8 % : 74 880'],
    ['rakoto@exemple.mg', $nuitsD, 936000, '2026-12-18', 'fidélité', 5, 46800, 'Exemple D2 : fidélité 5 % : 46 800'],
    ['faly@exemple.mg', $nuitsE, 1350000, '2026-12-18', 'aucune', 0, 0, 'Exemple E : aucune (haute saison)'],
    ['inconnu@exemple.mg', $nuitsF, 3700000, '2026-12-18', 'longue durée', 15, 555000, 'Exemple F : longue durée 15 % : 555 000'],
    ['inconnu@exemple.mg', $nuitsG, 2600000, '2027-02-26', 'longue durée', 10, 260000, 'Exemple G : longue durée 10 % : 260 000'],
];

for ($i = 0; $i < count($casRemise); $i++) {
    $email = $casRemise[$i][0];
    $nuits = $casRemise[$i][1];
    $sousTotal = $casRemise[$i][2];
    $jour = $casRemise[$i][3];
    $typeAttendu = $casRemise[$i][4];
    $pourcentageAttendu = $casRemise[$i][5];
    $montantAttendu = $casRemise[$i][6];
    $texte = $casRemise[$i][7];

    $total++;
    $remise = Remises::remiseRetenue($db, $email, $nuits, $sousTotal, $jour);
    if ($remise['type'] === $typeAttendu
        && $remise['pourcentage'] === $pourcentageAttendu
        && $remise['montant'] === $montantAttendu) {
        echo "OK     ", $texte, "\n";
        $reussis++;
    } else {
        echo "ERREUR ", $texte, " (obtenu : ", $remise['type'], " ", $remise['pourcentage'], " % : ", $remise['montant'], ")\n";
    }
}

echo "\n", $reussis, " / ", $total, " essais réussis\n";
