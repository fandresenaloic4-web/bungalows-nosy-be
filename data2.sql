-- data2.sql
-- Niveau 2 : éléments SQL utiles aux nouvelles règles (R8 à R12).
--
-- Aucune nouvelle table n'est nécessaire : les remises, la taxe et l'acompte
-- sont des règles calculées en PHP (classes Remise, Taxe, Acompte).
-- Ce fichier ajoute seulement ce qui aide R9 :
--   - un index pour retrouver les réservations d'un client par courriel ;
--   - une vue qui normalise le courriel (majuscules et espaces autour ignorés).
--
-- Ce fichier est rejoué à chaque connexion par Base.php, mais IF NOT EXISTS
-- évite toute écriture une fois les éléments créés (pas de verrou SQLite inutile).
-- Pour modifier la vue : la supprimer (DROP VIEW) ou supprimer data/bungalows.sqlite.

CREATE INDEX IF NOT EXISTS idx_reservation_email ON reservation(email);

-- Même normalisation que Remise::normaliserEmail() : strtoupper(trim($email)).
CREATE VIEW IF NOT EXISTS vue_reservation_client AS
SELECT id,
       id_bungalow,
       UPPER(TRIM(email)) AS email_normalise,
       arrivee,
       depart,
       statut
FROM reservation;
