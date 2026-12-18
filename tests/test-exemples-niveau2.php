<?php
declare(strict_types=1);

// Vérification des exemples B, C, D, D2, E, F et G du sujet (N2.10, §4), de bout en bout :
// nuits -> prix de chaque nuit -> sous-total -> remise -> net -> taxe -> acompte.
// Lancer depuis le dossier du projet : php tests/test-exemples-niveau2.php

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Devis;
use Bungalows\Remises;
use Bungalows\Tarif;

$db = Base::enMemoire();
$db->exec(file_get_contents(__DIR__ . '/../seed.sql'));

// nom, bungalow, arrivée, départ, adultes, courriel, date du jour,
// puis attendus : nuits, sous-total, type de remise, %, montant remise, net, taxe, acompte
$exemples = [
    ['B', 2, '2027-02-08', '2027-02-15', 2, 'inconnu@exemple.mg', '2026-12-18',
        7, 1332000, 'longue durée', 10, 133200, 1198800, 28000, 360000],
    ['C', 2, '2027-02-08', '2027-02-15', 2, 'faly@exemple.mg', '2026-12-18',
        7, 1332000, 'longue durée', 10, 133200, 1198800, 28000, 360000],
    ['D', 2, '2027-02-08', '2027-02-13', 3, 'faly@exemple.mg', '2026-12-18',
        5, 936000, 'fidélité', 8, 74880, 861120, 30000, 259000],
    ['D2', 2, '2027-02-08', '2027-02-13', 2, 'rakoto@exemple.mg', '2026-12-18',
        5, 936000, 'fidélité', 5, 46800, 889200, 20000, 267000],
    ['E', 2, '2027-07-13', '2027-07-18', 2, 'faly@exemple.mg', '2026-12-18',
        5, 1350000, 'aucune', 0, 0, 1350000, 20000, 405000],
    ['F', 3, '2027-03-01', '2027-03-15', 2, 'inconnu@exemple.mg', '2026-12-18',
        14, 3700000, 'longue durée', 15, 555000, 3145000, 28000, 944000],
    ['G', 3, '2027-03-01', '2027-03-11', 2, 'inconnu@exemple.mg', '2027-02-26',
        10, 2600000, 'longue durée', 10, 260000, 2340000, 28000, 2340000],
];

$reussis = 0;
for ($i = 0; $i < count($exemples); $i++) {
    $e = $exemples[$i];
    $nom = $e[0];
    $idBungalow = $e[1];
    $arrivee = $e[2];
    $depart = $e[3];
    $adultes = $e[4];
    $email = $e[5];
    $jour = $e[6];

    // Prix de base du bungalow, lu en base
    $requete = $db->prepare("SELECT prix_base FROM bungalow WHERE id = ?");
    $requete->execute([$idBungalow]);
    $prixBase = (int) $requete->fetchColumn();

    // Nuits et sous-total
    $detail = Tarif::detailNuits($prixBase, $arrivee, $depart);
    $nuits = [];
    $sousTotal = 0;
    for ($n = 0; $n < count($detail); $n++) {
        $nuits[] = $detail[$n][0];
        $sousTotal = $sousTotal + $detail[$n][1];
    }

    // Remise, net, taxe, acompte
    $remise = Remises::remiseRetenue($db, $email, $nuits, $sousTotal, $jour);
    $net = $sousTotal - $remise['montant'];
    $taxe = Devis::taxe($adultes, count($nuits));
    $acompte = Devis::acompte($net, $arrivee, $jour);

    $obtenu = [count($nuits), $sousTotal, $remise['type'], $remise['pourcentage'], $remise['montant'], $net, $taxe, $acompte];
    $attendu = [$e[7], $e[8], $e[9], $e[10], $e[11], $e[12], $e[13], $e[14]];

    if ($obtenu === $attendu) {
        echo "OK     Exemple ", $nom, " : ", count($nuits), " nuits, sous-total ", $sousTotal,
            ", remise ", $remise['type'], " ", $remise['pourcentage'], " % : ", $remise['montant'],
            ", net ", $net, ", taxe ", $taxe, ", acompte ", $acompte, "\n";
        $reussis++;
    } else {
        echo "ERREUR Exemple ", $nom, "\n";
        echo "       attendu : ", implode(' | ', $attendu), "\n";
        echo "       obtenu  : ", implode(' | ', $obtenu), "\n";
    }
}

echo "\n", $reussis, " / ", count($exemples), " exemples vérifiés\n";
