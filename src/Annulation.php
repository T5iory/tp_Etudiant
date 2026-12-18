<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Annulation
{
    /**
     * R13 + R14 : pénalité d'annulation, remboursement et reste dû.
     *
     * @param int    $net        net de la réservation (ariary)
     * @param int    $verse      somme déjà versée (l'acompte)
     * @param string $arrivee    date d'arrivée AAAA-MM-JJ
     * @param string $aujourdhui date d'annulation AAAA-MM-JJ (paramètre, jamais date())
     * @return array{jours:int, haute:bool, pourcentage:int, penalite:int, remboursement:int, resteDu:int}
     */
    public static function calculer(int $net, int $verse, string $arrivee, string $aujourdhui): array
    {
        // Jours entre l'annulation et l'arrivée (négatif si l'arrivée est dépassée)
        $jours = Dates::ecartJours($aujourdhui, $arrivee);

        // R14 : seule la nuit d'arrivée décide. Haute saison : seuils doublés.
        $haute = Saison::coefficient($arrivee) === 150;
        $k = $haute ? 2 : 1;

        // R13 : paliers (14 / 7 / 2 jours, x2 en haute saison)
        if ($jours >= 14 * $k) {
            $pourcentage = 0;
        } elseif ($jours >= 7 * $k) {
            $pourcentage = 30;
        } elseif ($jours >= 2 * $k) {
            $pourcentage = 70;
        } else {
            $pourcentage = 100;          // inclut l'arrivée dépassée (jours négatifs)
        }

        // Arrondi à l'ariary le plus proche, 0,5 vers le haut, sans float
        $penalite = intdiv($net * $pourcentage + 50, 100);

        return [
            'jours'         => $jours,
            'haute'         => $haute,
            'pourcentage'   => $pourcentage,
            'penalite'      => $penalite,
            'remboursement' => max(0, $verse - $penalite),
            'resteDu'       => max(0, $penalite - $verse),
        ];
    }

    /**
     * N3.3 : annule une réservation (suppression logique, jamais de DELETE).
     * @return array{type:string, texte:string} message pour la page
     */
    public static function annuler(PDO $db, int $id, string $aujourdhui): array
    {
        // La date d'annulation doit être une vraie date
        if (Dates::lire($aujourdhui) === null) {
            return ['type' => 'erreur', 'texte' => "La date du jour est invalide."];
        }

        // Refus 1 : réservation inconnue
        $req = $db->prepare('SELECT * FROM reservation WHERE id = ?');
        $req->execute([$id]);
        $r = $req->fetch();
        if (!$r) {
            return ['type' => 'erreur', 'texte' => "Réservation inconnue."];
        }

        // Refus 2 : déjà annulée
        if ($r['statut'] !== 'CONFIRMEE') {
            return ['type' => 'erreur', 'texte' => "La réservation n° $id est déjà annulée."];
        }

        // Refus 3 : date d'annulation >= départ (séjour terminé)
        if ($aujourdhui >= $r['depart']) {
            return ['type' => 'erreur', 'texte' => "Annulation impossible : le séjour est terminé (départ le {$r['depart']})."];
        }

        // Calcul R13 / R14
        $c = self::calculer((int) $r['net'], (int) $r['verse'], $r['arrivee'], $aujourdhui);

        // Suppression logique : la ligne reste, seul le statut change
        $maj = $db->prepare(
            "UPDATE reservation
                SET statut = 'ANNULEE', penalite = ?, remboursement = ?, annulee_le = ?
              WHERE id = ? AND statut = 'CONFIRMEE'"
        );
        $maj->execute([$c['penalite'], $c['remboursement'], $aujourdhui, $id]);

        $texte = "Réservation n° $id annulée : pénalité {$c['penalite']} Ar ({$c['pourcentage']} %), "
            . "remboursement {$c['remboursement']} Ar";
        if ($c['resteDu'] > 0) {
            $texte .= ", reste dû {$c['resteDu']} Ar";
        }
        return ['type' => 'ok', 'texte' => $texte . '.'];
    }
}