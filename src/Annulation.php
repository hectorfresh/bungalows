<?php
declare(strict_types=1);

namespace Bungalows;

/**
 * Pénalité d'annulation (R13, R14), en % du net, selon les jours avant l'arrivée.
 * Les seuils sont doublés si la nuit d'arrivée est de haute saison (R14).
 * Table de décision détaillée dans NOTES.md.
 */
final class Annulation
{
    /** Pourcentage de pénalité pour une annulation à $dateAnnulation avant $arrivee. */
    public function pourcentagePenalite(string $dateAnnulation, string $arrivee): int
    {
        $jours = Dates::ecartJours($dateAnnulation, $arrivee);
        $haute = (new Saisons())->estHauteSaison($arrivee);

        if ($haute) {
            return $jours >= 28 ? 0 : ($jours >= 14 ? 30 : ($jours >= 4 ? 70 : 100));
        }
        return $jours >= 14 ? 0 : ($jours >= 7 ? 30 : ($jours >= 2 ? 70 : 100));
    }

    /**
     * Calcule pénalité, remboursement et reste dû à partir de la ligne de réservation.
     * pénalité arrondie au plus proche ; remboursement = max(0, versé − pénalité) ;
     * reste dû = max(0, pénalité − versé).
     */
    public function calculer(array $reservation, string $dateAnnulation): array
    {
        $pourcentage = $this->pourcentagePenalite($dateAnnulation, (string) $reservation['arrivee']);
        $penalite = intdiv((int) $reservation['net'] * $pourcentage + 50, 100);
        $verse = (int) $reservation['verse'];

        return [
            'jours_avant' => Dates::ecartJours($dateAnnulation, (string) $reservation['arrivee']),
            'pourcentage' => $pourcentage,
            'penalite' => $penalite,
            'remboursement' => max(0, $verse - $penalite),
            'reste_du' => max(0, $penalite - $verse),
        ];
    }
}
