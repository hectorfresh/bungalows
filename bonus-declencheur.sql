-- Bonus B : la base se défend elle-même.
-- Refuse toute insertion d'une réservation CONFIRMEE qui chevauche une autre
-- réservation CONFIRMEE du même bungalow (mêmes bornes que la disponibilité :
-- arrivee < autre.depart ET autre.arrivee < depart), même hors de l'application.
-- À charger dans la base : sqlite3 data/bungalows.sqlite < bonus-declencheur.sql
-- (ou, en PHP : $db->exec(file_get_contents('bonus-declencheur.sql'))).

CREATE TRIGGER refuse_chevauchement
BEFORE INSERT ON reservation
WHEN NEW.statut = 'CONFIRMEE'
  AND EXISTS (
      SELECT 1 FROM reservation
      WHERE id_bungalow = NEW.id_bungalow
        AND statut = 'CONFIRMEE'
        AND arrivee < NEW.depart
        AND depart > NEW.arrivee
  )
BEGIN
    SELECT RAISE(ABORT, 'CHEVAUCHEMENT');
END;
