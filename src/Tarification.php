<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/**
 * Devis complet (R8 à R12) : remises non cumulables, taxe de séjour, acompte.
 * S'appuie sur Saisons pour le prix des nuits, la haute saison et le séjour minimal.
 */
final class Tarification
{
    /** Nombre de séjours terminés du client, identifié par son courriel (R9). */
    public function compterSejoursTermines(PDO $db, string $email, string $jour): int
    {
        $stmt = $db->prepare(
            "SELECT COUNT(*) FROM reservation
             WHERE statut = 'CONFIRMEE' AND depart <= :jour
               AND LOWER(TRIM(email)) = :email"
        );
        $stmt->execute([':jour' => $jour, ':email' => mb_strtolower(trim($email))]);
        return (int) $stmt->fetchColumn();
    }

    /** Remise de fidélité en % (R9) : inapplicable si une nuit est de haute saison. */
    public function remiseFidelite(PDO $db, string $email, string $jour, array $nuits): int
    {
        $saisons = new Saisons();
        foreach ($nuits as $nuit) {
            if ($saisons->estHauteSaison($nuit)) {
                return 0;
            }
        }
        $nb = $this->compterSejoursTermines($db, $email, $jour);
        return $nb >= 5 ? 8 : ($nb >= 2 ? 5 : 0);
    }

    /** Remise de longue durée en % selon le nombre de nuits (R8). */
    public function remiseLongueDuree(int $nbNuits): int
    {
        return $nbNuits >= 14 ? 15 : ($nbNuits >= 7 ? 10 : 0);
    }

    /**
     * La plus forte remise s'applique, sans cumul (R10) ;
     * en cas d'égalité, la longue durée est retenue.
     * Retourne ['type' => ..., 'pourcentage' => int, 'montant' => int en Ar].
     */
    public function meilleureRemise(int $sousTotal, int $nbNuits, int $pctFidelite): array
    {
        $pctLongue = $this->remiseLongueDuree($nbNuits);
        if ($pctLongue >= $pctFidelite) {
            [$type, $pct] = ['Longue durée', $pctLongue];
        } else {
            [$type, $pct] = ['Fidélité', $pctFidelite];
        }
        if ($pct === 0) {
            $type = 'Aucune';
        }
        return [
            'type' => $type,
            'pourcentage' => $pct,
            'montant' => intdiv($sousTotal * $pct + 50, 100),
        ];
    }

    /** Taxe de séjour : 2 000 Ar par adulte et par nuit, sur les 7 premières nuits (R11). */
    public function taxeSejour(int $adultes, array $nuits): int
    {
        return 2000 * $adultes * min(count($nuits), 7);
    }

    /**
     * Acompte en ligne (R12) : 30 % du net, arrondi au millier supérieur sans dépasser le net ;
     * net entier si l'arrivée est dans moins de 7 jours à la date du jour.
     */
    public function acompte(int $net, string $arrivee, string $jour): int
    {
        if (Dates::ecartJours($jour, $arrivee) < 7) {
            return $net;
        }
        return min(intdiv($net * 30 + 99999, 100000) * 1000, $net);
    }

    /**
     * Ordre de calcul : nuits -> prix de chaque nuit -> sous-total -> remise la plus forte
     * -> net -> taxe -> total -> acompte. $demande doit déjà être valide et libre.
     */
    public function calculer(PDO $db, array $bungalow, array $demande, string $jour): array
    {
        $saisons = new Saisons();
        $nuits = Dates::nuits($demande['arrivee'], $demande['depart']);
        $detail = $saisons->prixParNuit((int) $bungalow['prix_base'], $demande['arrivee'], $demande['depart']);

        $sousTotal = 0;
        foreach ($detail as [, $prix]) {
            $sousTotal += $prix;
        }

        $pctFidelite = $this->remiseFidelite($db, (string) $demande['email'], $jour, $nuits);
        $remise = $this->meilleureRemise($sousTotal, count($nuits), $pctFidelite);
        $net = $sousTotal - $remise['montant'];
        $taxe = $this->taxeSejour((int) $demande['adultes'], $nuits);

        $ligneRemise = $remise['pourcentage'] === 0
            ? ['Remise', 'Aucune']
            : ['Remise (' . $remise['type'] . ' ' . $remise['pourcentage'] . ' %)', $remise['montant']];

        return [
            'nb_nuits' => count($nuits),
            'sous_total' => $sousTotal,
            'remise_type' => $remise['type'],
            'remise_pourcentage' => $remise['pourcentage'],
            'remise_montant' => $remise['montant'],
            'net' => $net,
            'taxe' => $taxe,
            'total' => $net + $taxe,
            'acompte' => $this->acompte($net, $demande['arrivee'], $jour),
            'detail' => $detail,
            'lignes' => [
                ['Nombre de nuits', (string) count($nuits)],
                ['Sous-total', $sousTotal],
                $ligneRemise,
                ['Net', $net],
                ['Taxe de séjour', $taxe],
                ['Total', $net + $taxe],
                ['Acompte à verser en ligne', $this->acompte($net, $demande['arrivee'], $jour)],
            ],
        ];
    }
}
