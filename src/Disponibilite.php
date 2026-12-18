<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Disponibilite
{
    /**
     * Vérifie que le bungalow est libre sur [arrivee, depart).
     * Deux séjours se chevauchent ssi arrivee1 < depart2 ET arrivee2 < depart1.
     */
    public function estLibre(PDO $db, int $idBungalow, string $arrivee, string $depart, ?int $ignorerReservation = null): bool
    {
        // Une seule requête : réservations CONFIRMEE en conflit + fermetures en conflit.
        $ignorer = $ignorerReservation !== null ? 'AND id != :ignorer' : '';
        $sql = "SELECT COALESCE(SUM(nb), 0) FROM (
                    SELECT COUNT(*) AS nb FROM reservation
                    WHERE id_bungalow = :b AND statut = 'CONFIRMEE'
                      AND arrivee < :depart AND depart > :arrivee $ignorer
                    UNION ALL
                    SELECT COUNT(*) AS nb FROM fermeture
                    WHERE id_bungalow = :b
                      AND debut < :depart AND fin > :arrivee
                )";

        $params = [':b' => $idBungalow, ':arrivee' => $arrivee, ':depart' => $depart];
        if ($ignorerReservation !== null) {
            $params[':ignorer'] = $ignorerReservation;
        }

        $stmt = $db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() === 0;
    }
}