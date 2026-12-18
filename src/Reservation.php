<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use PDOException;

/**
 * Réservation sûre (R15) : disponibilité vérifiée et insertion dans la même
 * transaction, verrouillée dès le début par BEGIN IMMEDIATE.
 * La transaction est terminée par COMMIT ou ROLLBACK dans tous les cas.
 */
final class Reservation
{
    /**
     * Contrôle la demande, calcule le devis et enregistre la réservation
     * (acompte considéré comme versé) si tout est accepté.
     * Retourne ['ok' => bool, 'erreurs' => [...], 'devis' => ?array, 'id' => ?int].
     */
    public function reserver(PDO $db, array $demande, array $bungalow, string $jour): array
    {
        $demarree = false;
        try {
            $db->exec('BEGIN IMMEDIATE');
            $demarree = true;

            $erreurs = (new Validation())->verifier($demande, $bungalow, $jour);
            $devis = null;
            $id = null;

            if ($erreurs === []) {
                $idBungalow = (int) $demande['id_bungalow'];
                $arrivee = (string) $demande['arrivee'];
                $depart = (string) $demande['depart'];

                $nuits = Dates::nuits($arrivee, $depart);
                $minimum = (new Saisons())->minimumSejour($nuits);
                if (count($nuits) < $minimum) {
                    $erreurs[] = "Séjour trop court : {$minimum} nuits minimum requises pour ces dates.";
                }
                if (!(new Disponibilite())->estLibre($db, $idBungalow, $arrivee, $depart)) {
                    $erreurs[] = 'Bungalow occupé : un séjour confirmé ou une fermeture couvre cette période.';
                }

                if ($erreurs === []) {
                    $devis = (new Tarification())->calculer($db, $bungalow, $demande, $jour);
                    $db->prepare(
                        "INSERT INTO reservation
                         (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
                          statut, net, taxe, verse, cree_le)
                         VALUES (?, ?, ?, ?, ?, ?, ?, 'CONFIRMEE', ?, ?, ?, ?)"
                    )->execute([
                        $idBungalow,
                        $demande['nom_client'],
                        $demande['email'],
                        $arrivee,
                        $depart,
                        (int) $demande['adultes'],
                        (int) $demande['enfants'],
                        $devis['net'],
                        $devis['taxe'],
                        $devis['acompte'],
                        $jour,
                    ]);
                    $id = (int) $db->lastInsertId();
                }
            }

            if ($erreurs === []) {
                $db->exec('COMMIT');
                $demarree = false;
                return ['ok' => true, 'erreurs' => [], 'devis' => $devis, 'id' => $id];
            }

            $db->exec('ROLLBACK');
            $demarree = false;
            return ['ok' => false, 'erreurs' => $erreurs, 'devis' => null, 'id' => null];
        } catch (PDOException $e) {
            if ($demarree) {
                try {
                    $db->exec('ROLLBACK');
                } catch (PDOException) {
                    // Transaction déjà absente : le refus ci-dessous reste la réponse.
                }
            }
            if (str_contains($e->getMessage(), 'locked') || str_contains($e->getMessage(), 'busy')) {
                return [
                    'ok' => false,
                    'erreurs' => ['Réservation concurrente en cours : bungalow temporairement indisponible, réessayez.'],
                    'devis' => null,
                    'id' => null,
                ];
            }
            throw $e;
        }
    }
}
