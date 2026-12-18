<?php
declare(strict_types=1);

namespace Bungalows;

final class Validation
{
    /**
     * Contrôle des dates d'un séjour (N1.1 / R1).
     * @return string[] liste d'erreurs (liste vide = dates valides)
     */
    public static function erreursDates(string $arrivee, string $depart, string $aujourdhui): array
    {
        $a = Dates::lire($arrivee);
        $d = Dates::lire($depart);
        $j = Dates::lire($aujourdhui);

        if ($j === null) {
            return ["La date du jour est invalide."];
        }

        $erreurs = [];
        if ($a === null) {
            $erreurs[] = "La date d'arrivée est invalide (format AAAA-MM-JJ).";
        }
        if ($d === null) {
            $erreurs[] = "La date de départ est invalide (format AAAA-MM-JJ).";
        }
        if ($erreurs) {
            return $erreurs;          
        }

        if ($a < $j) {
            $erreurs[] = "L'arrivée ne peut pas être dans le passé.";
        }
        if ($d <= $a) {
            $erreurs[] = "Le départ doit être strictement après l'arrivée.";
        }
        return $erreurs;
    }

        /**
     * Tous les contrôles de la demande (N1.1 + N1.2).
     * @param array<string,mixed>      $saisie   résultat de demande()
     * @param array<string,mixed>|null $bungalow ligne de la table bungalow (null si introuvable)
     * @return string[]
     */
    public static function erreurs(array $saisie, ?array $bungalow, string $aujourdhui, Disponibilite $dispo): array
    {
        if (Dates::lire($saisie['arrivee']) === null
            || Dates::lire($saisie['depart']) === null
            || Dates::lire($aujourdhui) === null) {
            return self::erreursDates($saisie['arrivee'], $saisie['depart'], $aujourdhui);
        }

        $erreurs = self::erreursDates($saisie['arrivee'], $saisie['depart'], $aujourdhui);

        $nuits = Dates::ecartJours($saisie['arrivee'], $saisie['depart']);
        if ($nuits > 30) {
            $erreurs[] = "Le séjour ne peut pas dépasser 30 nuits ($nuits demandées).";
        }

        if ($saisie['adultes'] < 1) {
            $erreurs[] = "Il faut au moins un adulte.";
        }

        if ($bungalow === null) {
            $erreurs[] = "Bungalow inconnu.";
        } else {
            $places = $saisie['adultes'] + intdiv($saisie['enfants'] + 1, 2);
            if ($places > (int) $bungalow['capacite']) {
                $erreurs[] = "Capacité dépassée : $places place(s) nécessaire(s), "
                    . "le bungalow en offre " . (int) $bungalow['capacite'] . ".";
            }
        }

        $datesCoherentes = self::erreursDates($saisie['arrivee'], $saisie['depart'], $aujourdhui) === [];
            if ($datesCoherentes
                && !$dispo->estLibre($saisie['id_bungalow'], $saisie['arrivee'], $saisie['depart'])) {
                $erreurs[] = "Le bungalow n'est pas disponible sur ces dates.";
            }

        return $erreurs;
    }
}