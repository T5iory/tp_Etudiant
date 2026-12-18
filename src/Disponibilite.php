<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Disponibilite
{
    public function __construct(private PDO $db)
    {
    }

    /** Nombre de réservations confirmées et de fermetures en conflit avec le séjour demandé */
    public function nombreConflits(int $idBungalow, string $arrivee, string $depart, int $idIgnore = 0): int
    {
        $sql = "SELECT
                (SELECT COUNT(*) FROM reservation
                  WHERE id_bungalow = ?
                    AND statut = 'CONFIRMEE'
                    AND arrivee < ? AND ? < depart
                    AND id != ?)
              + (SELECT COUNT(*) FROM fermeture
                  WHERE id_bungalow = ?
                    AND debut < ? AND ? < fin)";
        $requete = $this->db->prepare($sql);
        $requete->execute([
            $idBungalow, $depart, $arrivee, $idIgnore,
            $idBungalow, $depart, $arrivee,
        ]);
        return (int) $requete->fetchColumn();
    }

    public function estLibre(int $idBungalow, string $arrivee, string $depart, int $idIgnore = 0): bool
    {
        $conflits = $this->nombreConflits($idBungalow, $arrivee, $depart, $idIgnore);
        if ($conflits === 0) {
            return true;
        } else {
            return false;
        }
    }
}
