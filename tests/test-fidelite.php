<?php
declare(strict_types=1);

// Jeux d'essai de la remise de fidélité (N2.7), sur une base neuve en mémoire.
// Lancer depuis le dossier du projet : php tests/test-fidelite.php

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Remises;

$db = Base::enMemoire();
$db->exec(file_get_contents(__DIR__ . '/../seed.sql'));

$reussis = 0;
$total = 0;

// 1. Nombre de séjours terminés : courriel, date du jour, résultat attendu, explication
$casSejours = [
    ['rakoto@exemple.mg', '2026-12-18', 2, 'Rakoto au 18/12/2026 : 2 séjours terminés'],
    ['faly@exemple.mg', '2026-12-18', 5, 'Faly au 18/12/2026 : 5 séjours terminés (février 2027 pas encore fini)'],
    ['  FALY@Exemple.MG ', '2026-12-18', 5, 'Courriel avec majuscules et espaces : nettoyé, 5 séjours'],
    ['inconnu@exemple.mg', '2026-12-18', 0, 'Client inconnu : 0 séjour'],
    ['rakoto@exemple.mg', '2027-01-13', 2, 'Rakoto au 13/01/2027 : séjour 10 -> 14 janvier pas encore fini'],
    ['rakoto@exemple.mg', '2027-01-14', 3, 'Rakoto au 14/01/2027 : départ le jour même, le séjour compte'],
];

for ($i = 0; $i < count($casSejours); $i++) {
    $email = $casSejours[$i][0];
    $jour = $casSejours[$i][1];
    $attendu = $casSejours[$i][2];
    $texte = $casSejours[$i][3];

    $total++;
    $obtenu = Remises::sejoursTermines($db, $email, $jour);
    if ($obtenu === $attendu) {
        echo "OK     ", $texte, "\n";
        $reussis++;
    } else {
        echo "ERREUR ", $texte, " (obtenu : ", $obtenu, ")\n";
    }
}

// 2. Pourcentage de fidélité, avec des listes de nuits écrites à la main
$nuitsFevrier = ['2027-02-08', '2027-02-09', '2027-02-10', '2027-02-11', '2027-02-12'];
$nuitsJuillet = ['2027-07-13', '2027-07-14', '2027-07-15', '2027-07-16', '2027-07-17'];

// courriel, nuits, date du jour, pourcentage attendu, explication
$casPourcentage = [
    ['faly@exemple.mg', $nuitsFevrier, '2026-12-18', 8, 'Exemple D : Faly, 8 -> 13 février : 8 %'],
    ['rakoto@exemple.mg', $nuitsFevrier, '2026-12-18', 5, 'Exemple D2 : Rakoto, 8 -> 13 février : 5 %'],
    ['inconnu@exemple.mg', $nuitsFevrier, '2026-12-18', 0, 'Client inconnu, 8 -> 13 février : 0 %'],
    ['faly@exemple.mg', $nuitsJuillet, '2026-12-18', 0, 'Exemple E : Faly, 13 -> 18 juillet (15 juillet haute saison) : 0 %'],
];

for ($i = 0; $i < count($casPourcentage); $i++) {
    $email = $casPourcentage[$i][0];
    $nuits = $casPourcentage[$i][1];
    $jour = $casPourcentage[$i][2];
    $attendu = $casPourcentage[$i][3];
    $texte = $casPourcentage[$i][4];

    $total++;
    $obtenu = Remises::pourcentageFidelite($db, $email, $nuits, $jour);
    if ($obtenu === $attendu) {
        echo "OK     ", $texte, "\n";
        $reussis++;
    } else {
        echo "ERREUR ", $texte, " (obtenu : ", $obtenu, " %)\n";
    }
}

// 3. Un séjour annulé ne compte pas : on annule un séjour terminé de Rakoto
$db->exec("UPDATE reservation SET statut = 'ANNULEE' WHERE email = 'rakoto@exemple.mg' AND arrivee = '2026-03-02'");
$total++;
$obtenu = Remises::sejoursTermines($db, 'rakoto@exemple.mg', '2026-12-18');
if ($obtenu === 1) {
    echo "OK     Rakoto après annulation d'un séjour terminé : 1 séjour\n";
    $reussis++;
} else {
    echo "ERREUR Rakoto après annulation d'un séjour terminé (obtenu : ", $obtenu, ")\n";
}

echo "\n", $reussis, " / ", $total, " essais réussis\n";
