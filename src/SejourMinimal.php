<?php
declare(strict_types=1);

namespace Bungalows;

final class SejourMinimal
{
    /**
     * R7 : nombre minimal de nuits exigé pour ce séjour.
     * 5 si une nuit tombe du 24 déc. au 1er janv. (inclus),
     * sinon 3 si une nuit est de haute saison, sinon 1.
     * @param string[] $nuits liste des nuits (AAAA-MM-JJ), comme Dates::nuits()
     */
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