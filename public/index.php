<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Annulation;
use Bungalows\Base;
use Bungalows\Dates;
use Bungalows\Disponibilite;
use Bungalows\ProchaineArrivee;
use Bungalows\Reservation;
use Bungalows\Saisons;
use Bungalows\Tarification;
use Bungalows\Validation;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', function () {
    // Bonus A : prochaine arrivée libre (paramètres en GET, défauts raisonnables).
    $q = Flight::request()->query;
    $idBungalow = (int) ($q->id_bungalow ?: 1);
    $nbNuits = (int) ($q->nb_nuits ?: 3);
    $debut = (string) ($q->debut ?: jourDuFormulaire());

    $db = Base::ouvrir();
    $stmt = $db->prepare('SELECT * FROM bungalow WHERE id = ?');
    $stmt->execute([$idBungalow]);
    $trouvee = $stmt->fetch() === false
        ? 'Bungalow inexistant'
        : (new ProchaineArrivee())->trouver($db, $idBungalow, $nbNuits, $debut) ?? 'Aucune dans un horizon d’un an';

    page(['prochaine' => [
        'id_bungalow' => $idBungalow,
        'nb_nuits' => $nbNuits,
        'debut' => $debut,
        'resultat' => $trouvee,
    ]]);
});

Flight::route('POST /devis', function () {
    $demande = demande();
    $jour = jourDuFormulaire();
    $db = Base::ouvrir();

    $stmt = $db->prepare('SELECT * FROM bungalow WHERE id = ?');
    $stmt->execute([$demande['id_bungalow']]);
    $bungalow = $stmt->fetch();

    $lignes = [];
    $detail = [];
    if ($bungalow === false) {
        $erreurs = ['Bungalow inexistant.'];
    } else {
        $erreurs = (new Validation())->verifier($demande, $bungalow, $jour);
        if ($erreurs === []) {
            // Demande valide : séjour minimal (R7) et disponibilité (R2), refus cumulables.
            $nuits = Dates::nuits($demande['arrivee'], $demande['depart']);
            $minimum = (new Saisons())->minimumSejour($nuits);
            if (count($nuits) < $minimum) {
                $erreurs[] = "Séjour trop court : {$minimum} nuits minimum requises pour ces dates.";
            }
            if (!(new Disponibilite())->estLibre($db, (int) $demande['id_bungalow'], $demande['arrivee'], $demande['depart'])) {
                $erreurs[] = 'Bungalow occupé : un séjour confirmé ou une fermeture couvre cette période.';
            }
            if ($erreurs === []) {
                $devis = (new Tarification())->calculer($db, $bungalow, $demande, $jour);
                $lignes = $devis['lignes'];
                $detail = $devis['detail'];
            }
        }
    }

    page([
        'saisie' => $demande,
        'jour' => $jour,
        'resultat' => [
            'erreurs' => $erreurs,
            'lignes' => $lignes,
            'detail' => $detail,
            'reservable' => $erreurs === [],
        ],
    ]);
});

Flight::route('POST /annuler/@id', function ($id) {
    $jour = jourDuFormulaire();
    $db = Base::ouvrir();

    $stmt = $db->prepare('SELECT * FROM reservation WHERE id = ?');
    $stmt->execute([(int) $id]);
    $reservation = $stmt->fetch();

    if ($reservation === false) {
        $message = ['type' => 'erreur', 'texte' => 'Réservation inconnue.'];
    } elseif ($reservation['statut'] === 'ANNULEE') {
        $message = ['type' => 'erreur', 'texte' => 'Réservation déjà annulée.'];
    } elseif ($jour >= $reservation['depart']) {
        $message = ['type' => 'erreur', 'texte' => 'Annulation refusée : séjour terminé (date égale ou postérieure au départ).'];
    } else {
        $calcul = (new Annulation())->calculer($reservation, $jour);
        $db->prepare('UPDATE reservation SET statut = ?, penalite = ?, remboursement = ?, annulee_le = ? WHERE id = ?')
            ->execute(['ANNULEE', $calcul['penalite'], $calcul['remboursement'], $jour, $reservation['id']]);
        $ar = fn ($n) => number_format((int) $n, 0, ',', ' ') . ' Ar';
        $message = ['type' => 'ok', 'texte' => "Réservation annulée : pénalité {$calcul['pourcentage']} % ({$ar($calcul['penalite'])}), remboursement {$ar($calcul['remboursement'])}, reste dû {$ar($calcul['reste_du'])}."];
    }

    page(['message' => $message]);
});

Flight::route('POST /reserver', function () {
    $demande = demande();
    $jour = jourDuFormulaire();
    $db = Base::ouvrir();

    $stmt = $db->prepare('SELECT * FROM bungalow WHERE id = ?');
    $stmt->execute([$demande['id_bungalow']]);
    $bungalow = $stmt->fetch();

    if ($bungalow === false) {
        page(['saisie' => $demande, 'jour' => $jour, 'message' => ['type' => 'erreur', 'texte' => 'Bungalow inexistant.']]);
        return;
    }

    $resultat = (new Reservation())->reserver($db, $demande, $bungalow, $jour);
    if ($resultat['ok']) {
        $acompte = number_format((int) $resultat['devis']['acompte'], 0, ',', ' ') . ' Ar';
        page([
            'saisie' => $demande,
            'jour' => $jour,
            'message' => ['type' => 'ok', 'texte' => "Réservation enregistrée (n° {$resultat['id']}) : acompte de {$acompte} versé."],
            'resultat' => ['erreurs' => [], 'lignes' => $resultat['devis']['lignes'], 'detail' => $resultat['devis']['detail'], 'reservable' => false],
        ]);
        return;
    }

    page([
        'saisie' => $demande,
        'jour' => $jour,
        'resultat' => ['erreurs' => $resultat['erreurs'], 'lignes' => [], 'detail' => [], 'reservable' => false],
    ]);
});

Flight::start();
