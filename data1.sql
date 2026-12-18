-- data1.sql
-- Vues SQL utilisées par la règle de disponibilité (R2).
-- Ce fichier est rejoué à chaque connexion par Base.php : les vues sont
-- recréées proprement (DROP puis CREATE), sans toucher aux données.
-- Syntaxe officielle : https://sqlite.org/lang_createview.html

DROP VIEW IF EXISTS vue_occupation;
DROP VIEW IF EXISTS vue_reservation_active;

-- 1) Réservations qui bloquent vraiment un bungalow.
--    R2 : seules les réservations CONFIRMEE comptent (une ANNULEE ne bloque plus).
CREATE VIEW vue_reservation_active AS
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
CREATE VIEW vue_occupation (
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
