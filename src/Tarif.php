<?php
declare(strict_types=1);

namespace Bungalows;

final class Tarif
{
    /** R6 : coefficient (en %) des nuits de vendredi et samedi */
    private const COEF_WEEKEND = 120;

    /**
     * Prix d'une nuit en ariary (entier).
     * base × saison% × week-end% / 10 000, arrondi à l'ariary le plus proche (0,5 vers le haut).
     */
    public static function prixNuit(int $prixBase, string $nuit): int
    {
        $coefSaison = Saison::coefficient($nuit);

        // format('N') : 1 = lundi ... 5 = vendredi, 6 = samedi, 7 = dimanche
        $jour = (int) Dates::lire($nuit)->format('N');
        $coefWeekend = ($jour === 5 || $jour === 6) ? self::COEF_WEEKEND : 100;

        $x = $prixBase * $coefSaison * $coefWeekend;   // entiers uniquement

        return intdiv($x + 5000, 10000);               // arrondi 0,5 vers le haut
    }

    /**
     * Liste des nuits d'un séjour avec leur prix (signature P5).
     * @return array<int, array{0:string, 1:int}> [[nuit, prix], ...]
     */
    public static function detailNuits(int $prixBase, string $arrivee, string $depart): array
    {
        $liste = [];
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $liste[] = [$nuit, self::prixNuit($prixBase, $nuit)];
        }
        return $liste;
    }
}