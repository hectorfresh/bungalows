<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/**
 * Bonus A : prochaine arrivée libre.
 * Pour un bungalow, un nombre de nuits et une date de début de recherche,
 * première date d'arrivée dont les nuits consécutives sont libres,
 * ou null si aucune dans un horizon d'un an.
 */
final class ProchaineArrivee
{
    public function trouver(PDO $db, int $idBungalow, int $nbNuits, string $debut): ?string
    {
        if ($nbNuits < 1 || Dates::lire($debut) === null) {
            return null;
        }

        $finRecherche = Dates::ajouter($debut, 365);
        $disponibilite = new Disponibilite();
        for ($arrivee = $debut; $arrivee <= $finRecherche; $arrivee = Dates::ajouter($arrivee, 1)) {
            if ($disponibilite->estLibre($db, $idBungalow, $arrivee, Dates::ajouter($arrivee, $nbNuits))) {
                return $arrivee;
            }
        }
        return null;
    }
}
