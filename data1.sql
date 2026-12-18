-- data1.sql
-- Vues SQL utilisées par la règle de disponibilité (R2).
-- Ce fichier est rejoué à chaque connexion par Base.php, mais IF NOT EXISTS
-- évite toute écriture une fois les vues créées (pas de verrou SQLite inutile).
-- Pour modifier une vue : la supprimer (DROP VIEW) ou supprimer data/bungalows.sqlite.
-- Syntaxe officielle : https://sqlite.org/lang_createview.html

-- 1) Réservations qui bloquent vraiment un bungalow.
--    R2 : seules les réservations CONFIRMEE comptent (une ANNULEE ne bloque plus).
CREATE VIEW IF NOT EXISTS vue_reservation_active AS
SELECT r.id,
       r.id_bungalow,
       r.arrivee,
       r.depart
FROM reservation AS r
JOIN bungalow AS b ON b.id = r.id_bungalow
WHERE r.statut = 'CONFIRMEE';

-- 2) Toutes les occupations d'un bungalow : réservations confirmées + fermetures.
--    Convention : `debut` est inclus, `fin` est exclu (une nuit = [debut, fin[).
--    `id_reservation` vaut NULL pour une fermeture : aucune réservation à ignorer.
CREATE VIEW IF NOT EXISTS vue_occupation (
    id_bungalow,
    debut,
    fin,
    type_occupation,
    id_reservation
) AS
SELECT a.id_bungalow,
       a.arrivee,
       a.depart,
       'RESERVATION',
       a.id
FROM vue_reservation_active AS a

UNION ALL

SELECT f.id_bungalow,
       f.debut,
       f.fin,
       'FERMETURE',
       NULL
FROM fermeture AS f;
