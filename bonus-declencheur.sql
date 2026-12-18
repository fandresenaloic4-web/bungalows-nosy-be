-- Bonus B : la base se défend elle-même.
-- Refuse l'insertion d'une réservation CONFIRMEE qui chevauche une autre
-- réservation CONFIRMEE du même bungalow, avec le message CHEVAUCHEMENT.
--
-- Chevauchement = au moins une nuit commune :
--   arrivee_existante < depart_nouveau  ET  depart_existant > arrivee_nouveau
--
-- Application : sqlite3 data/bungalows.sqlite < bonus-declencheur.sql

DROP TRIGGER IF EXISTS declencheur_chevauchement;

CREATE TRIGGER declencheur_chevauchement
BEFORE INSERT ON reservation
WHEN NEW.statut = 'CONFIRMEE'
BEGIN
    SELECT RAISE(ABORT, 'CHEVAUCHEMENT')
    FROM reservation
    WHERE id_bungalow = NEW.id_bungalow
      AND statut = 'CONFIRMEE'
      AND arrivee < NEW.depart
      AND depart > NEW.arrivee
    LIMIT 1;
END;
