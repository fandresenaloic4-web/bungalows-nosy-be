# Notes du binôme

**Binôme :** HAJANIRIVO Miranto Christinah (A) et  ANDRIAMAHERISON Fandresena Hajasoa Loic (B)
**Groupe / classe :** groupe B / S5

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | R1, R3, R4 | R2 |
| 2 | R5, R6, R7, comptage R9 | R8, R9 (règle), R10, R11, R12 |
| 3 | R13, R14 | R15 |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

**Niveau 1**
* `src/Disponibilite.php` : dit si un bungalow est libre sur une période (`estLibre`).
* `src/Validation.php` : valide les dates, la capacité et la durée (R1, R3, R4).

**Niveau 2**
* `src/Saison.php` : coefficient de saison d'une nuit (100, 120 ou 150) (R5).
* `src/Tarif.php` : prix d'une nuit, majoration week-end, détail nuit par nuit, sous-total, séjour minimal (R6, R7).
* `src/Clients.php` : comptage SQL des séjours terminés d'un client, courriel normalisé (R9).
* `src/Remise.php` : remise de longue durée, remise de fidélité et choix de la plus forte (R8, R9, R10).
* `src/Taxe.php` : taxe de séjour, 7 premières nuits, adultes seulement (R11).
* `src/Acompte.php` : acompte de 30 % du net, plafonné au net, ou net entier si l'arrivée est proche (R12).
* `src/Devis.php` : assemble toutes les lignes du devis.

**Niveau 3**
* `src/Reservation.php` : refait les contrôles et le devis, puis insère dans une transaction `BEGIN IMMEDIATE` … `COMMIT` / `ROLLBACK` (R15).
* `concurrence.php` (racine) : montre (a) la double réservation sans verrou et (b) le blocage avec verrou.
* `src/Annulation.php` : pénalité (R13, R14), remboursement, reste dû et annulation logique.
* `src/ProchaineArrivee.php` : première arrivée libre sur un horizon d'un an (Bonus A).


### Architecture du devis (ordre de calcul)

1. `Dates::nuits(arrivee, depart)` : liste des nuits du séjour.
2. `Tarif::prixNuit(prix_base, nuit)` pour chaque nuit : base × saison × week-end / 10 000, arrondi à l'ariary (R5, R6).
3. `Tarif::sousTotal(detail)` : somme des prix des nuits.
4. `Clients::nbSejoursTermines(email, date du jour)` : séjours terminés du client (R9).
5. `Tarif::contientHauteSaison(arrivee, depart)` : au moins une nuit en haute saison ?
6. `Remise::choisir(nuits, séjours terminés, haute saison)` : la remise la plus forte (R8, R9, R10).
7. `Remise::montant(sous-total, pourcentage)` : montant de la remise.
8. `net = sous-total − remise`.
9. `Taxe::montant(adultes, nuits)` : taxe de séjour (R11).
10. `total = net + taxe`.
11. `Acompte::montant(net, arrivee, date du jour)` : acompte (R12).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R2 | Arrivée le jour d'un départ (Ylang 16→18 janv. après 14→16) | Accepté : aucune nuit commune | `test-disponibilite.php` |
| 2 | R2 | Une seule nuit commune (13→15 contre 14→16 janv.) | Refusé | `test-disponibilite.php` |
| 3 | R2 | Départ le jour d'une fermeture (27 fév.→1er mars) | Accepté : la borne `fin` est exclue | `test-disponibilite.php` |
| 4 | R2 | Arrivée le jour de la réouverture (8→10 mars) | Accepté | `test-disponibilite.php` |
| 5 | R2 | Réservation `ANNULEE` sur la période | Ne bloque plus le bungalow | `test-disponibilite.php` |
| 6 | R2 | `$ignorerReservationId` sur le séjour de Rasoa | 14→16 janv. redevient libre | `test-disponibilite.php` |
| 7 | R6 | Vendredi en haute saison (16 juil. 2027) | Saison × week-end : 150 % × 120 % = 324 000 Ar | Jeu d'essai du TP |
| 8 | R7 | 20→23 déc. : 3 nuits en haute saison | Minimum 3 : le séjour est accepté (et non 1) | Jeu d'essai du TP |
| 9 | R9 | Client fidèle mais une nuit en haute saison (E) | Remise fidélité non applicable (0 %) | Exemple E |
| 10 | R10 | Longue durée 10 % contre fidélité 8 % (C) | La plus forte gagne : 10 %, fidélité écartée | Exemple C |
| 11 | R11 | Séjour de 14 nuits (F) | Taxe sur les 7 premières nuits : 28 000 Ar | Exemple F |
| 12 | R12 | Arrivée dans 3 jours (G) | Net entier exigé, pas 30 % | Exemple G |
| 13 | R15 | Deux réservations simultanées sur le même séjour | `BEGIN IMMEDIATE` : la deuxième est bloquée puis refusée | `concurrence.php` |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| 14 ou plus (28 ou plus en haute saison) | 0 % | 0 % |
| 7 à 13 (14 à 27) | 30 % | 30 % |
| 2 à 6 (4 à 13) | 70 % | 70 % |
| 0 ou 1 (0 à 3), ou arrivée dépassée | 100 % | 100 % |

Seule la nuit d'arrivée est considérée pour décider du doublement des seuils.

## Réponses aux questions

1. **Condition de chevauchement.** Deux séjours `[a1, d1[` et `[a2, d2[` se chevauchent si et seulement si `a1 < d2 ET d1 > a2` : le début de l'un est avant la fin de l'autre, dans les deux sens. Avec deux segments sur une droite, ils se couvrent si aucun n'est entièrement à gauche de l'autre (`d1 <= a2` ou `d2 <= a1`) ; la négation donne bien `d1 > a2 ET d2 > a1`. Application aux quatre cas :
   - 10→14 et 14→16 : `10 < 16` vrai, mais `14 > 14` faux → **pas de chevauchement** ;
   - 10→14 et 13→15 : `10 < 15` et `14 > 13` → **chevauchement** (nuit du 13) ;
   - 10→20 et 12→13 : `10 < 13` et `20 > 12` → **chevauchement** (le second est inclus) ;
   - 10→12 et 10→12 : les deux conditions sont vraies → **chevauchement**.
2. **Pourquoi accepter une arrivée le jour d'un départ ?** Parce qu'une nuit est `[arrivée, départ[` : le jour du départ n'est pas une nuit, donc les deux séjours n'ont aucune nuit en commun. Exemple réel : le client A quitte le bungalow le matin, le client B arrive l'après-midi, et la femme de chambre nettoie entre les deux. Refuser ferait perdre une nuit à la gérante et empêcherait les séjours dos à dos, très fréquents dans un petit hôtel.
3. **Non cumulable (R10) ou non applicable (R9) ?** Dans l'exemple C, la remise de fidélité est *applicable* : le client a 5 séjours terminés et aucune nuit de haute saison. Mais R10 interdit de cumuler les remises : la longue durée (10 %) est plus forte que la fidélité (8 %), donc elle est écartée. Dans l'exemple E, la fidélité n'est *pas applicable* : au moins une nuit est en haute saison, donc R9 dit qu'elle ne s'applique pas du tout (0 %), même si le client est fidèle. « Non applicable » = les conditions de la règle ne sont pas réunies ; « non cumulable » = la règle pourrait s'appliquer, mais une autre remise plus forte est choisie.
4. **Pourquoi 28 000 Ar de taxe pour 14 nuits (F) ?** La taxe est de 2 000 Ar par adulte et par nuit, mais seulement sur les 7 premières nuits : 2 000 × 2 adultes × 7 nuits = 28 000 Ar. Les nuits au-delà de la 7e ne sont pas taxées et les enfants sont exonérés.
7. **Double réservation entre le contrôle et l'insertion.** Sans verrou, les deux clients lisent le même état « libre » avant que l'un ait écrit :

   ```
   Client A : vérifie (libre) -> insère
   Client B :     vérifie (libre) -> insère
   ```

   Les deux contrôles réussissent, donc deux réservations sont créées. `BEGIN IMMEDIATE` prend le verrou d'écriture dès le début de la transaction : B ne peut pas commencer tant que A n'a pas terminé (`COMMIT` ou `ROLLBACK`). Après le `COMMIT` de A, B refait son contrôle et voit le bungalow occupé : sa demande est refusée. Le verrou sérialise les réservations.

## Question bonus

**Le déclencheur rend-il `BEGIN IMMEDIATE` inutile ? Non.**

Le déclencheur garantit l'invariant « pas deux réservations `CONFIRMEE` qui se chevauchent » au moment de l'`INSERT`, même pour un `INSERT` écrit à la main ou par un autre programme. Pour cette insertion précise, il ferme bien la fenêtre de course : SQLite sérialise les écritures, donc le contrôle et l'insertion du déclencheur sont atomiques.

Mais il ne remplace pas la transaction métier :

1. Il ne couvre que l'`INSERT` : un `UPDATE` qui change les dates, ou qui repasse une réservation de `ANNULEE` à `CONFIRMEE`, n'est pas contrôlé (sauf à écrire d'autres déclencheurs).
2. Il ne contrôle que les réservations, pas les fermetures du bungalow (R2 les inclut).
3. Il intervient à la fin : la validation, la disponibilité, le séjour minimal et le devis ont déjà été calculés. Sans verrou, deux demandes font tout ce travail en parallèle et la seconde échoue seulement à l'insertion, avec une erreur SQL à traduire, après d'éventuels autres effets (paiement, journal…).
4. `BEGIN IMMEDIATE` rend l'ensemble « vérifier + insérer + autres écritures » atomique (tout ou rien). Le déclencheur ne protège que l'insertion.
5. Avec `BEGIN IMMEDIATE`, la deuxième demande attend puis refait son contrôle : elle reçoit un refus clair (« bungalow occupé ») au lieu d'une erreur de contrainte.

Conclusion : défense en profondeur. `BEGIN IMMEDIATE` sert à coordonner et à rendre l'opération atomique ; le déclencheur est la dernière barrière, y compris pour les écritures faites hors de l'application.

## Bogue le plus instructif

1. **Symptôme** : `POST /devis` renvoyait « 500 Internal Server Error » alors que le calcul du devis fonctionnait en ligne de commande.
2. **Cause** : dans `accueil.php`, `foreach ($resultat['detail'] as [$nuit, $prix])` déstructurait des clés numériques alors que `Tarif::detailNuits()` renvoie `['nuit' => ..., 'prix' => ...]` ; l'avertissement « Undefined array key 0 » était transformé en `ErrorException` par Flight.
3. **Correction** : boucler sur `$ligne` et utiliser `$ligne['nuit']` et `$ligne['prix']`.
4. **Vérification** : les 9 exemples A à H + D2 passent maintenant via `/devis`.
5. **Leçon** : un simple avertissement PHP peut devenir une erreur fatale selon le gestionnaire d'erreurs ; il faut tester la vraie route, pas seulement la classe métier.
