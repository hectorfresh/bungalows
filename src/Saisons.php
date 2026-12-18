<?php
declare(strict_types=1);

namespace Bungalows;

/**
 * Saisons, prix d'une nuit et séjour minimal (R5, R6, R7).
 * Convention convenue avec Tarification :
 *   coefficient(string $nuit)          -> 150, 120 ou 100
 *   prixParNuit(int, string, string)  -> [[nuit, prix], ...]
 *   minimumSejour(array $nuits)       -> 5, 3 ou 1
 */
final class Saisons
{
    /** Coefficient de saison d'une nuit selon `MM-JJ`, bornes incluses (R5). */
    public function coefficient(string $nuit): int
    {
        $md = substr($nuit, 5);

        // Haute saison : 15 juillet–15 septembre et 15 décembre–5 janvier.
        if (($md >= '07-15' && $md <= '09-15') || $md >= '12-15' || $md <= '01-05') {
            return 150;
        }
        // Moyenne saison : 1er mai–14 juillet et 16 septembre–30 novembre.
        if (($md >= '05-01' && $md <= '07-14') || ($md >= '09-16' && $md <= '11-30')) {
            return 120;
        }
        return 100;
    }

    public function estHauteSaison(string $nuit): bool
    {
        return $this->coefficient($nuit) === 150;
    }

    /** Vendredi (5) et samedi (6) sont majorés (R6). */
    public function estWeekEnd(string $nuit): bool
    {
        $jour = (int) Dates::lire($nuit)->format('N');
        return $jour === 5 || $jour === 6;
    }

    /**
     * Prix d'une nuit en ariary, entiers seulement :
     * base × saison% × week-end% / 10 000, arrondi au plus proche (0,5 vers le haut).
     */
    public function prixNuit(int $prixBase, string $nuit): int
    {
        $weekEnd = $this->estWeekEnd($nuit) ? 120 : 100;
        return intdiv($prixBase * $this->coefficient($nuit) * $weekEnd + 5000, 10000);
    }

    /** Détail nuit par nuit : [[nuit, prix], ...] de l'arrivée (incluse) au départ (exclu). */
    public function prixParNuit(int $prixBase, string $arrivee, string $depart): array
    {
        $detail = [];
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $detail[] = [$nuit, $this->prixNuit($prixBase, $nuit)];
        }
        return $detail;
    }

    /**
     * Séjour minimal en nuits (R7) : 5 si une nuit tombe du 24 décembre au 1er janvier,
     * sinon 3 si une nuit est de haute saison, sinon 1. L'exigence la plus forte gagne.
     */
    public function minimumSejour(array $nuits): int
    {
        $haute = false;
        foreach ($nuits as $nuit) {
            $md = substr($nuit, 5);
            if ($md >= '12-24' || $md <= '01-01') {
                return 5;
            }
            $haute = $haute || $this->estHauteSaison($nuit);
        }
        return $haute ? 3 : 1;
    }
}
