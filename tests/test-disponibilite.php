<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Disponibilite;

$db = Base::enMemoire();
$db->exec(file_get_contents(__DIR__ . '/../seed.sql'));
$dispo = new Disponibilite($db);

// bungalow, arrivée, départ, résultat attendu (true = libre), explication
$cas = [
    [1, '2027-01-14', '2027-01-16', false, 'Ylang 14 -> 16 janvier : occupé (séjour de Rasoa Miora)'],
    [1, '2027-01-13', '2027-01-15', false, 'Ylang 13 -> 15 janvier : occupé (une nuit en commun)'],
    [1, '2027-01-12', '2027-01-16', false, 'Ylang 12 -> 16 janvier : occupé'],
    [1, '2027-01-16', '2027-01-18', true,  'Ylang 16 -> 18 janvier : libre (arrivée le jour d\'un départ)'],
    [2, '2027-03-02', '2027-03-04', false, 'Vanille 2 -> 4 mars : occupé (fermeture)'],
    [2, '2027-02-27', '2027-03-01', true,  'Vanille 27 février -> 1er mars : libre (départ le jour de la fermeture)'],
    [2, '2027-03-08', '2027-03-10', true,  'Vanille 8 -> 10 mars : libre (arrivée le jour de la réouverture)'],
];

$reussis = 0;
for ($i = 0; $i < count($cas); $i++) {
    $bungalow = $cas[$i][0];
    $arrivee = $cas[$i][1];
    $depart = $cas[$i][2];
    $attendu = $cas[$i][3];
    $texte = $cas[$i][4];

    $obtenu = $dispo->estLibre($bungalow, $arrivee, $depart);
    if ($obtenu === $attendu) {
        echo "OK     ", $texte, "\n";
        $reussis++;
    } else {
        echo "ERREUR ", $texte, "\n";
    }
}

$idRakoto = (int) $db->query("SELECT id FROM reservation WHERE id_bungalow = 1 AND arrivee = '2027-01-10'")->fetchColumn();
if ($dispo->estLibre(1, '2027-01-11', '2027-01-13', $idRakoto) === true) {
    echo "OK     Ylang 11 -> 13 janvier en ignorant la réservation de Rakoto : libre\n";
    $reussis++;
} else {
    echo "ERREUR Ylang 11 -> 13 janvier en ignorant la réservation de Rakoto : libre\n";
}

echo "\n", $reussis, " / ", count($cas) + 1, " essais réussis\n";
