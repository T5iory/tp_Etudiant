<?php
declare(strict_types=1);

namespace Bungalows;

final class SejourMinimal
{
   
    public static function nuitsMinimales(array $nuits): int
    {
        $haute = false;

        foreach ($nuits as $nuit) {
            $md = substr($nuit, 5);                  // "MM-JJ"

            if ($md >= '12-24' || $md <= '01-01') {
                return 5;                            // l'exigence la plus forte gagne
            }
            if (Saison::coefficient($nuit) === 150) {
                $haute = true;
            }
        }

        return $haute ? 3 : 1;
    }
}