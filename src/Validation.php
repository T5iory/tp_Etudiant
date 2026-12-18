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
}