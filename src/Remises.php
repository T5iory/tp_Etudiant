<?php
declare(strict_types=1);

namespace Bungalows;

final class Remises
{

    public static function pourcentageDuree(array $nuits): int
    {
        $nombre = count($nuits);
        if ($nombre >= 14) {
            return 15;
        } else if ($nombre >= 7) {
            return 10;
        } else {
            return 0;
        }
    }
}
