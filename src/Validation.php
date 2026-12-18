<?php
declare(strict_types=1);

namespace Bungalows;

final class Validation
{
    /**
     * Valide une demande de séjour (R1, R3, R4).
     * Retourne un tableau de messages d'erreur (vide = valide).
     * $bungalow : ligne de la table bungalow (au moins 'capacite').
     * $jour     : date du jour au format AAAA-MM-JJ (paramètre, jamais date()).
     */
    public function verifier(array $demande, array $bungalow, string $jour): array
    {
        $arrivee = (string) $demande['arrivee'];
        $depart  = (string) $demande['depart'];
        $adultes = (int) $demande['adultes'];
        $enfants = (int) $demande['enfants'];

        // R1 : format AAAA-MM-JJ + date réelle. Si une date est invalide, SEUL ce refus s'affiche.
        $arrOk = Dates::lire($arrivee) !== null;
        $depOk = Dates::lire($depart) !== null;
        if (!$arrOk || !$depOk) {
            $msgs = [];
            if (!$arrOk) $msgs[] = "Date d'arrivée invalide : format AAAA-MM-JJ attendu.";
            if (!$depOk) $msgs[] = "Date de départ invalide : format AAAA-MM-JJ attendu.";
            return $msgs;
        }

        $erreurs = [];

        // R1 : arrivée pas dans le passé (arriver le jour même est permis).
        if ($arrivee < $jour) {
            $erreurs[] = "L'arrivée ne peut pas être dans le passé.";
        }

        // R1 : départ strictement après arrivée.
        if ($depart <= $arrivee) {
            $erreurs[] = "Le départ doit être strictement après l'arrivée.";
        }

        // R4 : 30 nuits au plus (seulement si la durée a un sens).
        if ($depart > $arrivee && Dates::ecartJours($arrivee, $depart) > 30) {
            $erreurs[] = "Un séjour dure 30 nuits au plus.";
        }

        // R4 : au moins un adulte.
        if ($adultes < 1) {
            $erreurs[] = "Il faut au moins un adulte.";
        }

        // Nombre d'enfants négatif (possible via une requête fabriquée) : refusé.
        if ($enfants < 0) {
            $erreurs[] = "Le nombre d'enfants ne peut pas être négatif.";
        }

        // R3 : capacité — adultes + ceil(enfants/2) ≤ capacité, en entiers.
        $places = $adultes + intdiv($enfants + 1, 2);
        if ($places > (int) $bungalow['capacite']) {
            $erreurs[] = "Capacité dépassée : {$places} place(s) demandée(s) pour {$bungalow['capacite']}.";
        }

        return $erreurs;
    }
}