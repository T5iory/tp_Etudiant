<?php
declare(strict_types=1);

namespace Bungalows;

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

        // R13 : paliers (14 / 7 / 2 jours, ×2 en haute saison)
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
}