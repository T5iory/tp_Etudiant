<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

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

    /**
     * Nombre de séjours terminés du client (R9) : réservations CONFIRMEE dont le départ
     * est à la date du jour ou avant. Le courriel est nettoyé (espaces autour, majuscules).
     */
    public static function sejoursTermines(PDO $db, string $email, string $aujourdhui): int
    {
        $emailNettoye = strtolower(trim($email));
        $sql = "SELECT COUNT(*) FROM reservation
                 WHERE LOWER(TRIM(email)) = ?
                   AND statut = 'CONFIRMEE'
                   AND depart <= ?";
        $requete = $db->prepare($sql);
        $requete->execute([$emailNettoye, $aujourdhui]);
        return (int) $requete->fetchColumn();
    }

    /**
     * Pourcentage de la remise de fidélité (R9).
     * 0 % si au moins une nuit est de haute saison.
     * Sinon 8 % à partir de 5 séjours terminés, 5 % à partir de 2, sinon 0 %.
     * @param string[] $nuits liste des nuits du séjour (dates AAAA-MM-JJ)
     */
    public static function pourcentageFidelite(PDO $db, string $email, array $nuits, string $aujourdhui): int
    {
        for ($i = 0; $i < count($nuits); $i++) {
            if (Saison::coefficient($nuits[$i]) === 150) {
                return 0;
            }
        }

        $termines = self::sejoursTermines($db, $email, $aujourdhui);
        if ($termines >= 5) {
            return 8;
        } else if ($termines >= 2) {
            return 5;
        } else {
            return 0;
        }
    }

    /**
     * Montant d'une remise en ariary (R10) : sous_total × pourcentage / 100,
     * arrondi à l'ariary le plus proche (0,5 vers le haut), en entiers seulement.
     */
    public static function montant(int $sousTotal, int $pourcentage): int
    {
        return intdiv($sousTotal * $pourcentage + 50, 100);
    }

    /**
     * Remise retenue (R10) : les remises ne se cumulent pas, on applique la plus forte.
     * En cas d'égalité de pourcentage, la remise de longue durée est retenue.
     * @param string[] $nuits liste des nuits du séjour (dates AAAA-MM-JJ)
     * @return array{type: string, pourcentage: int, montant: int}
     */
    public static function remiseRetenue(PDO $db, string $email, array $nuits, int $sousTotal, string $aujourdhui): array
    {
        $duree = self::pourcentageDuree($nuits);
        $fidelite = self::pourcentageFidelite($db, $email, $nuits, $aujourdhui);

        if ($duree === 0 && $fidelite === 0) {
            $type = 'aucune';
            $pourcentage = 0;
        } else if ($duree >= $fidelite) {
            $type = 'longue durée';
            $pourcentage = $duree;
        } else {
            $type = 'fidélité';
            $pourcentage = $fidelite;
        }

        return [
            'type' => $type,
            'pourcentage' => $pourcentage,
            'montant' => self::montant($sousTotal, $pourcentage),
        ];
    }
}
