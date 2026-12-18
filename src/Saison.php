<?php
declare(strict_types=1);

namespace Bungalows;

final class Saison
{
    public static function coefficient(string $nuit): int
    {
        $md = substr($nuit, 5);   // "MM-JJ", ex. "07-15"

        // Haute saison : 15 juillet - 15 septembre, et 15 décembre - 5 janvier
        if (($md >= '07-15' && $md <= '09-15')
            || $md >= '12-15'
            || $md <= '01-05') {
            return 150;
        }

        // Moyenne saison : 1er mai - 14 juillet, et 16 septembre - 30 novembre
        if (($md >= '05-01' && $md <= '07-14')
            || ($md >= '09-16' && $md <= '11-30')) {
            return 120;
        }

        // Basse saison : le reste (6 janvier - 30 avril, 1er - 14 décembre)
        return 100;
    }
}