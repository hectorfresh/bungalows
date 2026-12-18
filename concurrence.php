<?php
declare(strict_types=1);

/**
 * Preuve de concurrence (niveau 3, R15) — à lancer en ligne de commande :
 *   php concurrence.php
 *
 * (a) Vérification puis insertion SANS verrou : les deux connexions voient le
 *     bungalow libre et insèrent toutes les deux -> double réservation.
 * (b) Méthode protégée Reservation::reserver (BEGIN IMMEDIATE) : pendant que
 *     la première transaction est en cours, la seconde demande est refusée.
 *
 * Le script travaille sur une copie temporaire des données de démonstration
 * et la supprime à la fin ; la base data/bungalows.sqlite n'est pas touchée.
 */

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Disponibilite;
use Bungalows\Reservation;

$racine = __DIR__;
$fichier = sys_get_temp_dir() . '/bungalows-concurrence-' . getmypid() . '.sqlite';
@unlink($fichier);

function connexion(string $fichier, string $racine): PDO
{
    $db = new PDO('sqlite:' . $fichier);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->exec('PRAGMA foreign_keys = ON');
    $db->exec('PRAGMA busy_timeout = 0'); // échec immédiat si la base est verrouillée
    return $db;
}

function inserer(PDO $db, string $nom): int
{
    $db->prepare(
        "INSERT INTO reservation
         (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
          statut, net, taxe, verse, cree_le)
         VALUES (1, ?, 'test@exemple.mg', '2027-06-10', '2027-06-12', 2, 0,
                 'CONFIRMEE', 100000, 4000, 30000, '2026-12-18')"
    )->execute([$nom]);
    return (int) $db->lastInsertId();
}

$amorce = connexion($fichier, $racine);
$amorce->exec(file_get_contents($racine . '/schema.sql'));
$amorce->exec(file_get_contents($racine . '/seed.sql'));
$amorce = null;

$conflits = function (PDO $db): int {
    return (int) $db->query(
        "SELECT COUNT(*) FROM reservation
         WHERE id_bungalow = 1 AND statut = 'CONFIRMEE'
           AND arrivee < '2027-06-12' AND depart > '2027-06-10'"
    )->fetchColumn();
};

// (a) Sans verrou : contrôle et insertion séparés, entrelacés.
$a = connexion($fichier, $racine);
$b = connexion($fichier, $racine);
$dispo = new Disponibilite();
$libreA = $dispo->estLibre($a, 1, '2027-06-10', '2027-06-12');
$libreB = $dispo->estLibre($b, 1, '2027-06-10', '2027-06-12');
inserer($a, 'Client A (sans verrou)');
inserer($b, 'Client B (sans verrou)');
printf("(a) sans verrou : A voit libre=%s, B voit libre=%s, puis les deux insèrent -> %d réservations en conflit %s\n",
    $libreA ? 'oui' : 'non', $libreB ? 'oui' : 'non', $conflits($a),
    $conflits($a) === 2 ? '[double réservation]' : '[inattendu]');
$a->exec("DELETE FROM reservation WHERE email = 'test@exemple.mg'");
$a = $b = null;

// (b) Avec BEGIN IMMEDIATE (Reservation::reserver) : la seconde est refusée
//     pendant que la première transaction est encore en cours.
$demande = [
    'id_bungalow' => 1, 'nom_client' => 'Client Protégé', 'email' => 'protege@exemple.mg',
    'arrivee' => '2027-06-10', 'depart' => '2027-06-12', 'adultes' => 2, 'enfants' => 0,
];
$y = connexion($fichier, $racine);
$zy = connexion($fichier, $racine);
$bungalow = $y->query('SELECT * FROM bungalow WHERE id = 1')->fetch();

// Première transaction ouverte à la main, comme au milieu de reserver().
$y->exec('BEGIN IMMEDIATE');
$y->exec(
    "INSERT INTO reservation
     (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
      statut, net, taxe, verse, cree_le)
     VALUES (1, 'Client Protégé', 'protege@exemple.mg', '2027-06-10', '2027-06-12',
             2, 0, 'CONFIRMEE', 100000, 4000, 30000, '2026-12-18')"
);
$seconde = (new Reservation())->reserver($zy, $demande, $bungalow, '2026-12-18');
printf("(b) protégé, 1er en cours : la 2e demande est %s (%s)\n",
    $seconde['ok'] ? 'ACCEPTÉE (échec de la preuve)' : 'refusée',
    $seconde['erreurs'][0] ?? 'aucune erreur');
$y->exec('COMMIT');
$apres = (new Reservation())->reserver($zy, $demande, $bungalow, '2026-12-18');
printf("(b) protégé, après le COMMIT de la 1re : la même demande est %s (%s) ; réservations en conflit = %d\n",
    $apres['ok'] ? 'ACCEPTÉE (échec de la preuve)' : 'refusée',
    $apres['erreurs'][0] ?? 'aucune erreur', $conflits($zy));

$y = $zy = null;
@unlink($fichier);
echo "Terminée : le verrou BEGIN IMMEDIATE empêche la double réservation.\n";
