<?php
declare(strict_types=1);

namespace Bungalows;

final class Devis
{
    /**
     * Taxe de séjour (R11) : 2 000 Ar par adulte et par nuit,
     * comptée sur les 7 premières nuits seulement. Les enfants sont exonérés.
     */
    public static function taxe(int $adultes, int $nombreNuits): int
    {
        if ($nombreNuits > 7) {
            $nuitsTaxees = 7;
        } else {
            $nuitsTaxees = $nombreNuits;
        }
        return 2000 * $adultes * $nuitsTaxees;
    }

    /**
     * Acompte (R12) : 30 % du net, arrondi au millier d'ariary supérieur, sans dépasser le net.
     * Si l'arrivée est dans moins de 7 jours (à la date du jour), le net entier est exigé.
     */
    public static function acompte(int $net, string $arrivee, string $aujourdhui): int
    {
        $joursAvantArrivee = Dates::ecartJours($aujourdhui, $arrivee);
        if ($joursAvantArrivee < 7) {
            return $net;
        }

        // 30 % du net = net × 30 / 100 ; arrondi au millier supérieur = division par 1 000 arrondie vers le haut.
        // Donc : (net × 30 + 99 999) / 100 000, en division entière, puis × 1 000.
        $acompte = intdiv($net * 30 + 99999, 100000) * 1000;

        if ($acompte > $net) {
            return $net;
        } else {
            return $acompte;
        }
    }
}
