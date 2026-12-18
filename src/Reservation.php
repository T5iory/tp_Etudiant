<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Reservation
{
 
    public static function enregistrer(PDO $db, array $r, string $aujourdhui): int
    {
        // Verrou d'écriture pris tout de suite. Si une autre connexion l'a déjà, une exception est levée ici :
        // aucune transaction n'a été ouverte, il n'y a donc rien à annuler.
        $db->exec("BEGIN IMMEDIATE");
        $valide = false;

        try {
            // 1. Vérification, sous verrou
            $dispo = new Disponibilite($db);
            if ($dispo->estLibre($r['id_bungalow'], $r['arrivee'], $r['depart']) === false) {
                return 0;   // le finally fera le ROLLBACK
            }

            // 2. Insertion, toujours sous le même verrou
            $sql = "INSERT INTO reservation
                        (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
                         statut, net, taxe, verse, cree_le)
                    VALUES (?, ?, ?, ?, ?, ?, ?, 'CONFIRMEE', ?, ?, ?, ?)";
            $requete = $db->prepare($sql);
            $requete->execute([
                $r['id_bungalow'],
                $r['nom_client'],
                strtolower(trim($r['email'])),
                $r['arrivee'],
                $r['depart'],
                $r['adultes'],
                $r['enfants'],
                $r['net'],
                $r['taxe'],
                $r['verse'],
                $aujourdhui,
            ]);
            $id = (int) $db->lastInsertId();

            // 3. Tout s'est bien passé : on valide
            $db->exec("COMMIT");
            $valide = true;
            return $id;
        } finally {
            // Exécuté dans TOUS les cas : refus (return 0), exception, ou succès.
            // Si on n'a pas validé, on annule : la transaction n'est jamais laissée ouverte.
            if ($valide === false) {
                $db->exec("ROLLBACK");
            }
        }
    }
}
