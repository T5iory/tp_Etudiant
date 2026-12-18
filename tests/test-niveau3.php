<?php
declare(strict_types=1);

// Vérifications du niveau 3 (N3.10, R9, R15), sur une base neuve en mémoire :
//  1. le même séjour réservé deux fois : le second est refusé ;
//  2. séjours terminés : un séjour annulé ou futur ne compte pas.
// Lancer depuis le dossier du projet : php tests/test-niveau3.php

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Remises;
use Bungalows\Reservation;

$db = Base::enMemoire();
$db->exec(file_get_contents(__DIR__ . '/../seed.sql'));

$reussis = 0;
$total = 0;

function verifier(bool $condition, string $texte, int &$reussis, int &$total): void
{
    $total++;
    if ($condition) {
        echo "OK     ", $texte, "\n";
        $reussis++;
    } else {
        echo "ERREUR ", $texte, "\n";
    }
}

function demande(string $email, string $arrivee, string $depart): array
{
    return [
        'id_bungalow' => 1,
        'nom_client' => 'Rabe Hery',
        'email' => $email,
        'arrivee' => $arrivee,
        'depart' => $depart,
        'adultes' => 2,
        'enfants' => 0,
        'net' => 300000,
        'taxe' => 8000,
        'verse' => 90000,
    ];
}

// ---------------------------------------------------------------------------
// 1. Même séjour réservé deux fois (R15)
// ---------------------------------------------------------------------------
echo "1. Même séjour réservé deux fois\n";
$premier = Reservation::enregistrer($db, demande('rabe@exemple.mg', '2027-04-05', '2027-04-08'), '2026-12-18');
verifier($premier > 0, "Ylang 5 -> 8 avril 2027, première demande : acceptée", $reussis, $total);

$second = Reservation::enregistrer($db, demande('autre@exemple.mg', '2027-04-05', '2027-04-08'), '2026-12-18');
verifier($second === 0, "Même séjour, seconde demande : refusée", $reussis, $total);

$chevauche = Reservation::enregistrer($db, demande('autre@exemple.mg', '2027-04-07', '2027-04-10'), '2026-12-18');
verifier($chevauche === 0, "Ylang 7 -> 10 avril (une nuit en commun) : refusée", $reussis, $total);

$colle = Reservation::enregistrer($db, demande('autre@exemple.mg', '2027-04-08', '2027-04-10'), '2026-12-18');
verifier($colle > 0, "Ylang 8 -> 10 avril (arrivée le jour du départ) : acceptée", $reussis, $total);

// ---------------------------------------------------------------------------
// 2. Séjours terminés (R9) : annulé ou futur ne comptent pas
// ---------------------------------------------------------------------------
echo "\n2. Séjours terminés\n";
// Nouveau client, avec 2 séjours passés, 1 séjour passé annulé et 1 séjour futur
$sql = "INSERT INTO reservation
            (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
        VALUES (3, 'Soa Lala', 'soa@exemple.mg', ?, ?, 2, 0, ?, 500000, 8000, 150000, '2026-01-01')";
$requete = $db->prepare($sql);
$requete->execute(['2026-02-02', '2026-02-05', 'CONFIRMEE']);   // passé
$requete->execute(['2026-04-06', '2026-04-09', 'CONFIRMEE']);   // passé
$requete->execute(['2026-06-01', '2026-06-04', 'ANNULEE']);     // passé mais annulé
$requete->execute(['2027-05-03', '2027-05-06', 'CONFIRMEE']);   // futur

$n = Remises::sejoursTermines($db, 'soa@exemple.mg', '2026-12-18');
verifier($n === 2, "Soa : 2 passés comptés, l'annulé et le futur ignorés (2 séjours)", $reussis, $total);

$nuitsAvril = ['2027-04-12', '2027-04-13', '2027-04-14'];
$p = Remises::pourcentageFidelite($db, 'soa@exemple.mg', $nuitsAvril, '2026-12-18');
verifier($p === 5, "Soa : 2 séjours terminés -> fidélité 5 %", $reussis, $total);

// Faly : 6 réservations confirmées, dont une future (février 2027)
$n = Remises::sejoursTermines($db, 'faly@exemple.mg', '2026-12-18');
verifier($n === 5, "Faly au 18/12/2026 : le séjour futur de février 2027 ne compte pas (5 séjours)", $reussis, $total);

// Annuler un séjour terminé de Faly : il passe sous le seuil de 5
$db->exec("UPDATE reservation SET statut = 'ANNULEE' WHERE email = 'faly@exemple.mg' AND arrivee = '2025-08-05'");
$n = Remises::sejoursTermines($db, 'faly@exemple.mg', '2026-12-18');
verifier($n === 4, "Faly après annulation d'un séjour terminé : 4 séjours", $reussis, $total);
$p = Remises::pourcentageFidelite($db, 'faly@exemple.mg', $nuitsAvril, '2026-12-18');
verifier($p === 5, "Faly avec 4 séjours : fidélité 5 % au lieu de 8 %", $reussis, $total);

// Le séjour réservé à la partie 1 (avril 2027) ne compte pas tant qu'il n'est pas terminé
$n = Remises::sejoursTermines($db, 'rabe@exemple.mg', '2026-12-18');
verifier($n === 0, "Rabe au 18/12/2026 : séjour d'avril 2027 pas encore terminé (0 séjour)", $reussis, $total);
$n = Remises::sejoursTermines($db, 'rabe@exemple.mg', '2027-04-08');
verifier($n === 1, "Rabe au 08/04/2027 (jour du départ) : séjour terminé (1 séjour)", $reussis, $total);

echo "\n", $reussis, " / ", $total, " essais réussis\n";
