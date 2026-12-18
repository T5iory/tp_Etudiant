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
    public function nombreConflits(int $idBungalow, string $arrivee, string $depart): int
    {
        $sql = "SELECT
                (SELECT COUNT(*) FROM reservation
                  WHERE id_bungalow = :bungalow
                    AND statut = 'CONFIRMEE'
                    AND arrivee < :depart AND :arrivee < depart)
              + (SELECT COUNT(*) FROM fermeture
                  WHERE id_bungalow = :bungalow
                    AND debut < :depart AND :arrivee < fin)";
        $requete = $this->db->prepare($sql);
        $requete->execute([
            ':bungalow' => $idBungalow,
            ':arrivee' => $arrivee,
            ':depart' => $depart,
        ]);
        return (int) $requete->fetchColumn();
    }

    public function estLibre(int $idBungalow, string $arrivee, string $depart): bool
    {
        $conflits = $this->nombreConflits($idBungalow, $arrivee, $depart);
        if ($conflits === 0) {
            return true;
        } else {
            return false;
        }
    }
}
