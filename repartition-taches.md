# Répartition des tâches et conventions : TP Bungalows de Nosy Be

**Binôme : Miranto et Loïc**

Ce document fixe **qui fait quoi**, **dans quels fichiers**, et **comment on écrit le code** pour que chacun avance sans bloquer l'autre.

---

## 1. Principes de la répartition

- **Équité** : chaque niveau est coupé en deux parts de charge comparable, et le total sur le TP est équilibré (voir le bilan en section 6).
- **Indépendance** : chacun possède **ses propres fichiers** dans `src/`. On ne modifie jamais un fichier de l'autre sans l'en prévenir. Les deux parties communiquent uniquement par des **signatures de méthodes convenues à l'avance** (section 4), pas par du code partagé.
- **Relecture croisée** : avant de clore un niveau, chacun relit le code de l'autre (exigé par l'énoncé, § 1.4).
- **Chacun doit pouvoir expliquer tout le code en séance**, y compris la partie de l'autre.

> Par rapport au tableau de l'énoncé (§ 1.4), deux petits ajustements équilibrent la charge : le comptage des séjours terminés (R9) et l'assemblage du devis (route `/devis`) sont confiés à Miranto, car la part « remises, taxe, acompte » de Loïc est plus dense.

---

## 2. Étape 0 : mise en place (ensemble, avant le niveau 1)

| Tâche | Responsable |
|---|---|
| Créer le dépôt public vide, ajouter Loïc comme collaborateur, premier commit `Projet de départ`, `git push -u origin main` | **Miranto** |
| Cloner le dépôt, vérifier qu'il s'ouvre en navigation privée, lancer `composer install` et le serveur | **Loïc** |
| Créer `src/Montant.php` : méthode `arrondiPourcentage()` (arrondi entier, 0,5 vers le haut) utilisée par les deux | **Loïc** |
| Copier les modèles de journaux (`journal-ETU…` et `journal-ia-ETU…`), un par personne | **Chacun** |
| Relire ensemble les signatures de la section 4 et les valider | **Ensemble** |

---

## 3. Répartition par niveau

### Niveau 1 : disponibilité et validation

| | **Miranto** : validation de la demande | **Loïc** : disponibilité |
|---|---|---|
| Exigences | R1, R3, R4 | R2 |
| Fichiers | `src/Validation.php` | `src/Disponibilite.php` |
| À faire | Dates réelles `AAAA-MM-JJ`, arrivée pas dans le passé, départ strictement après l'arrivée ; capacité (`adultes + enfants/2` arrondi au supérieur) ; 30 nuits maximum ; au moins un adulte | Requête SQL unique avec paramètres liés qui **compte les lignes en conflit** (réservations `CONFIRMEE` + fermetures) ; paramètre optionnel pour ignorer une réservation précise |
| Route | Route `POST /devis` (appelle `Validation` puis `Disponibilite`, affiche les refus ou « demande acceptable ») | Fournit `Disponibilite::estLibre()` à Miranto |
| Documentation | Question 2 dans `NOTES.md` | Tableau des 4 chevauchements et question 1 dans `NOTES.md` |
| Jeux d'essai | Tous ceux de capacité, adulte, date invalide, départ ≤ arrivée, plus de 30 nuits, arrivée passée | Tous ceux « occupé », « arrivée le jour d'un départ », fermeture de Vanille |

**Fin du niveau 1** : relecture croisée, puis étiquette `niveau-1` (posée par Loïc) et `git push --tags`.

---

### Niveau 2 : tarification

| | **Miranto** : prix des nuits, séjour minimal, devis | **Loïc** : remises, taxe, acompte |
|---|---|---|
| Exigences | R5, R6, R7, comptage de R9 | R8, R9 (règle), R10, R11, R12 |
| Fichiers | `src/Saison.php`, `src/Tarif.php`, `src/Clients.php`, `src/Devis.php` | `src/Remise.php`, `src/Taxe.php`, `src/Acompte.php` |
| À faire | Coefficient de saison par nuit ; majoration week-end (vendredi et samedi) ; prix d'une nuit ; détail nuit par nuit ; sous-total ; séjour minimal (5, 3 ou 1 nuit) ; comptage SQL des séjours terminés d'un client (courriel normalisé) | Remise de longue durée (10 % / 15 %) ; remise de fidélité (5 % / 8 %, **non applicable** en haute saison) ; choix de la plus forte (égalité : longue durée) ; taxe de séjour (7 premières nuits, adultes seulement) ; acompte (30 % du net, arrondi au millier supérieur, plafonné au net, net entier si arrivée dans moins de 7 jours) |
| Route | Complète `POST /devis` : validation → disponibilité → séjour minimal → `Devis::calculer()` → affichage | Fournit des méthodes **pures** (sans base de données, sans `date()`) |
| Documentation | Architecture du devis (ordre de calcul) dans `NOTES.md` | Questions 3 et 4 dans `NOTES.md` |
| Jeux d'essai | Prix d'une nuit (4 fév., 5 fév., 16 juil.) ; séjour minimal (24→27 déc., 14→16 juil., 20→23 déc.) | Exemples A à H (remises, taxe, acompte), D2 (fidélité 5 %) |

**Fin du niveau 2** : relecture croisée, puis étiquette `niveau-2` (posée par Miranto).

> **Point de synchronisation** : Loïc n'a pas besoin du code de Miranto pour avancer. Il teste ses méthodes avec des valeurs écrites à la main (par exemple `sousTotal = 1332000`). Miranto, lui, assemble le devis dès que Loïc a poussé ses trois classes.

---

### Niveau 3 : annulation et réservation sûre

| | **Miranto** : annulation | **Loïc** : réservation sûre |
|---|---|---|
| Exigences | R13, R14 | R15 (et usage de R9) |
| Fichiers | `src/Annulation.php` | `src/Reservation.php`, `concurrence.php` |
| À faire | **Table de décision** dans `NOTES.md` (une ligne par palier, deux saisons) **avant** le code ; pénalité selon les jours avant l'arrivée (seuils doublés si la **nuit d'arrivée** est de haute saison) ; remboursement et reste dû ; suppression **logique** (`ANNULEE`, pénalité, remboursement, date d'annulation) ; refus : inconnue, déjà annulée, date ≥ départ | Refait tous les contrôles et le devis ; `BEGIN IMMEDIATE` puis `COMMIT` ou `ROLLBACK` dans **tous** les cas (y compris exception) ; enregistre net, taxe, acompte versé ; script `concurrence.php` avec **deux connexions** : (a) double réservation sans verrou, (b) seconde demande refusée avec verrou |
| Route | `POST /annuler/@id` | `POST /reserver` |
| Documentation | Questions 5 et 6 dans `NOTES.md` | Question 7 dans `NOTES.md` |
| Jeux d'essai | Tous les tableaux d'annulation (basse et haute saison) et les refus | Réserver deux fois le même séjour ; annuler puis recréer la même réservation |

**Fin du niveau 3** : relecture croisée, puis étiquette `niveau-3` (posée par Miranto).

---

### Bonus

| | **Miranto** | **Loïc** |
|---|---|---|
| Travail | **Bonus A** : prochaine arrivée libre (`src/ProchaineArrivee.php`, affichage dans la page) | **Bonus B** : déclencheur SQL `bonus-declencheur.sql` avec message `CHEVAUCHEMENT`, démontré par deux `INSERT` directs |
| Question | Question bonus : le déclencheur rend-il `BEGIN IMMEDIATE` inutile ? | |

---

### Livrables transversaux

| Livrable | Miranto | Loïc |
|---|---|---|
| `NOTES.md` | Sections « Miranto », architecture, 3 cas limites | Sections « Loïc », bogue instructif, 3 cas limites (≥ 5 au total) |
| Captures d'écran | Un refus, un devis | Une réservation, une annulation |
| Journal de bord et journal IA | Le sien (`ETU…`) | Le sien (`ETU…`) |

> Chacun fait les captures d'une fonctionnalité **qu'il n'a pas écrite** : cela vérifie le travail de l'autre.

---

## 4. Contrat entre les deux parties (signatures à respecter)

Toutes les classes sont dans l'espace de noms `Bungalows`. Une signature convenue ici **ne change plus** sans prévenir l'autre.

**Format d'une demande** (tableau associatif passé de la route aux classes) :
`['bungalowId' => int, 'arrivee' => string, 'depart' => string, 'adultes' => int, 'enfants' => int, 'email' => string]`

| Classe (auteur) | Méthode | Retour |
|---|---|---|
| `Montant` (Loïc) | `arrondiPourcentage(int $valeur, int $pourcentage, int $diviseur = 100): int` | entier arrondi, 0,5 vers le haut |
| `Validation` (Miranto) | `verifier(array $demande, string $dateDuJour, int $capacite): array` | liste de textes de refus (vide si valide) |
| `Disponibilite` (Loïc) | `estLibre(int $bungalowId, string $arrivee, string $depart, ?int $ignorerReservationId = null): bool` | `true` si aucune nuit en conflit |
| `Saison` (Miranto) | `coefficient(string $nuit): int` ; `estHauteSaison(string $nuit): bool` | `100`, `120` ou `150` ; booléen |
| `Tarif` (Miranto) | `prixNuit(int $prixBase, string $nuit): int` | prix de la nuit en Ar |
| `Tarif` (Miranto) | `detailNuits(int $prixBase, string $arrivee, string $depart): array` | liste de `['nuit' => string, 'prix' => int]` |
| `Tarif` (Miranto) | `sousTotal(array $detail): int` ; `sejourMinimal(string $arrivee, string $depart): int` ; `contientHauteSaison(string $arrivee, string $depart): bool` | entier ; nombre de nuits ; booléen |
| `Clients` (Miranto) | `nbSejoursTermines(string $email, string $dateDuJour): int` | nombre de séjours terminés |
| `Remise` (Loïc) | `meilleure(int $sousTotal, int $nbNuits, int $nbSejoursTermines, bool $contientHauteSaison): array` | `['type' => 'AUCUNE'\|'LONGUE_DUREE'\|'FIDELITE', 'pourcentage' => int, 'montant' => int]` |
| `Taxe` (Loïc) | `calculer(int $adultes, int $nbNuits): int` | taxe en Ar |
| `Acompte` (Loïc) | `calculer(int $net, string $arrivee, string $dateDuJour): int` | acompte en Ar |
| `Devis` (Miranto) | `calculer(array $demande, string $dateDuJour): array` | tableau `resultat` (`erreurs`, `lignes`, `detail`, `reservable`) |
| `Annulation` (Miranto) | `penalite(int $net, string $arrivee, string $dateAnnulation): int` | pénalité en Ar |
| `Annulation` (Miranto) | `annuler(int $reservationId, string $dateAnnulation): array` | `['ok' => bool, 'message' => string]` |
| `Reservation` (Loïc) | `reserver(array $demande, string $dateDuJour): array` | `['ok' => bool, 'message' => string]` |

---

## 5. Conventions de code (à respecter par les deux)

### 5.1 Fichiers et structure

- Un fichier = **une classe**. Le nom du fichier est celui de la classe : `Disponibilite.php` contient `class Disponibilite`.
- Début de chaque fichier : `<?php`, puis `declare(strict_types=1);`, puis `namespace Bungalows;`.
- Les classes sont dans `src/`. Les **règles de gestion ne vont jamais dans `public/index.php`** : une route lit la saisie, appelle une classe, transmet le résultat à la page, et reste courte.
- Chaque route est écrite dans un bloc séparé, précédé d'un commentaire `// ===== Route /devis (Miranto) =====`, pour éviter les conflits Git.

### 5.2 Nommage

| Élément | Règle | Exemple |
|---|---|---|
| Classe | `PascalCase`, nom commun, **en français sans accent** | `Disponibilite`, `Remise` |
| Méthode et fonction | `camelCase`, verbe à l'infinitif ou question booléenne (`est…`, `a…`) | `calculer()`, `estLibre()`, `estHauteSaison()` |
| Variable et paramètre | `camelCase`, sans accent, nom explicite | `$dateDuJour`, `$nbNuits`, `$sousTotal` |
| Constante | `MAJUSCULES_AVEC_TIRETS_BAS`, déclarée dans la classe | `NUITS_MAXIMUM`, `TAUX_ACOMPTE` |
| Colonne SQL et table | `snake_case`, noms de `schema.sql` à ne pas renommer | |

- Pas de noms d'une lettre (sauf `$i` pour un compteur de boucle) ni d'abréviations obscures (`$tmp`, `$x`, `$val`).
- Un booléen se nomme comme une question : `$estHauteSaison`, `$reservable`.

### 5.3 Fonctions et méthodes

- **Typage obligatoire** : chaque paramètre et chaque retour est typé (`int`, `string`, `bool`, `array`, `?int`).
- **Une méthode = une responsabilité**, idéalement moins de **25 lignes**. Au-delà, on découpe.
- Les règles de calcul sont des **méthodes pures** : mêmes entrées, même sortie, aucun accès base de données, aucun `date()`, aucune variable globale.
- **La date du jour est toujours un paramètre** (`string $dateDuJour`). Interdit : `date('Y-m-d')` dans une règle.
- Pas de nombre « magique » : `30`, `7`, `0.30`, `2000`… sont déclarés en **constantes** nommées.
- Un commentaire **PHPDoc en français** au-dessus de chaque méthode publique : rôle, paramètres, retour, exigence couverte (`R12`).

```php
/**
 * Calcule l'acompte à payer en ligne (R12).
 *
 * @param int    $net         Net en ariary (après remise, hors taxe)
 * @param string $arrivee     Date d'arrivée, AAAA-MM-JJ
 * @param string $dateDuJour  Date du jour (ou simulée), AAAA-MM-JJ
 * @return int                Acompte en ariary
 */
public static function calculer(int $net, string $arrivee, string $dateDuJour): int
```

### 5.4 Données : dates, montants, arrondis

- **Dates** : texte `AAAA-MM-JJ` partout. Pour lire, comparer ou ajouter des jours, on utilise `src/Dates.php`, pas du code de date réécrit.
- **Nuit** : désignée par la date du **soir**. Le jour du départ n'est **pas** une nuit.
- **Montants** : **entiers en ariary**. Aucun `float` dans un calcul d'argent.
- **Arrondi** : toujours via `Montant::arrondiPourcentage()`, jamais en recopiant la formule.
- **Courriel** : normalisé (`trim` + minuscules) **avant** toute comparaison ou requête.

### 5.5 SQL et base de données

- **Requêtes préparées uniquement**, avec paramètres liés **nommés** (`:bungalow`, `:arrivee`). Aucune concaténation de variables dans une requête.
- Les chevauchements se calculent **en SQL** (condition à deux comparaisons, bornes strictes), jamais par une boucle PHP sur toutes les réservations.
- On passe par `src/Base.php` pour la connexion, jamais une nouvelle connexion dans une règle de gestion (sauf dans `concurrence.php`, qui en ouvre deux volontairement).
- Une annulation est une **suppression logique** (`statut = 'ANNULEE'`). Aucun `DELETE` sur `reservation`.
- Toute transaction est fermée dans **tous** les cas : bloc `try { … COMMIT } catch (\Throwable $e) { ROLLBACK; … }`.

### 5.6 Gestion des refus et erreurs

- Un refus est une **liste de textes en français**, clairs, avec accents, écrits pour la gérante (« La capacité du bungalow est dépassée (5 places demandées pour 4). »).
- Les méthodes de règles **retournent** les refus ; elles ne les affichent pas et ne lèvent pas d'exception pour une demande invalide.
- Les exceptions sont réservées aux **erreurs techniques** (base inaccessible, etc.).
- Une date invalide produit **uniquement** ce refus (pas d'autres contrôles sur ces dates).

### 5.7 Présentation du code

- Norme **PSR-12** : indentation de 4 espaces, accolades, une instruction par ligne.
- Pas de code mort, pas de `var_dump` ni `echo` de débogage dans un commit.
- Pas de duplication : une règle écrite **une seule fois** dans sa classe, appelée ailleurs.

### 5.8 Tests

- Chaque personne vérifie **ses propres classes** avec les jeux d'essai de l'énoncé avant de pousser, et note le jeu d'essai vérifié dans son journal.
- Un script de test simple par classe (`tests/TestRemise.php`, par exemple) avec des comparaisons attendu / obtenu est recommandé : il évite de tout retester à la main après chaque modification.

---

## 6. Conventions Git et journaux

| Sujet | Règle |
|---|---|
| Branches | Une branche par tâche : `miranto/n1-validation`, `loic/n2-remises`. On ne travaille pas directement sur `main`. |
| Fusion | Une branche est fusionnée dans `main` **après relecture de l'autre** (pull request ou relecture en direct). |
| Avant de pousser | `git pull --rebase`, puis `git push`. Jamais de `push --force` sur `main`. |
| Commits | **Au moins un par tâche**, message court en français, au nom d'action : « Ajout du contrôle de capacité », « Correction de la borne de fermeture ». Un commit = un sujet. |
| Compte | Chacun commit avec **son propre compte**. |
| Étiquettes | `niveau-1`, `niveau-2`, `niveau-3`, posées après la relecture croisée, puis `git push --tags`. |
| Journal de bord | `journal/journal-ETU<numéro>.md`, un par personne : date et heure, niveau, tâche, **hash du commit** (7 caractères), jeu d'essai vérifié. Le hash doit correspondre à un commit **de son auteur**. |
| Journal IA | `journal/journal-ia-ETU<numéro>.md`, un par personne : outil, demande, réponse gardée / modifiée / rejetée, vérification, hash. |
| Confidentialité | Dépôt public : aucun mot de passe, aucune clé, aucune donnée réelle. Données fictives (`@exemple.mg`). |
| `NOTES.md` | Chacun écrit dans **sa propre section** (titres `## Miranto` et `## Loïc`) pour éviter les conflits de fusion. |

### Relectures croisées (liste de contrôle)

Avant de valider le code de l'autre, vérifier :

- [ ] Les signatures respectent la section 4.
- [ ] Les conventions de la section 5 sont suivies (typage, constantes, PHPDoc, noms).
- [ ] Aucun `float`, aucun `date()` caché, aucune concaténation SQL.
- [ ] Les bornes sont correctes (`<` et non `<=` pour les départs et arrivées).
- [ ] Les jeux d'essai de la partie concernée passent.
- [ ] Le journal contient le hash du commit correspondant.

---

## 7. Bilan de la charge

| Niveau | Miranto | Loïc |
|---|---|---|
| Étape 0 | Dépôt public | `Montant.php` |
| 1 | Validation (R1, R3, R4) + route `/devis` + question 2 | Disponibilité (R2) + tableau des chevauchements + question 1 |
| 2 | Saisons, week-end, séjour minimal (R5 à R7) + comptage des séjours (R9) + `Devis` | Remises, taxe, acompte (R8 à R12) + questions 3 et 4 |
| 3 | Annulation (R13, R14) + table de décision + route `/annuler` + questions 5 et 6 | Réservation sûre (R15) + route `/reserver` + `concurrence.php` + question 7 |
| Bonus | Bonus A (prochaine arrivée libre) + question bonus | Bonus B (déclencheur SQL) |
| Livraison | Captures : refus, devis | Captures : réservation, annulation |

**Total** : chacun porte environ la moitié des exigences (R1 à R15), 3 à 4 questions, une route principale et un bonus.

---

## 8. Ordre de travail conseillé

1. **Ensemble** : étape 0, validation des signatures (30 minutes).
2. **En parallèle** : chacun code sa part du niveau 1 sur sa branche, avec ses jeux d'essai.
3. **Ensemble** : relecture croisée, fusion dans `main`, étiquette `niveau-1`.
4. Répéter pour les niveaux 2 et 3.
5. **Ensemble** : bonus (si le temps le permet), `NOTES.md` final, captures, vérification du dépôt en navigation privée, dernier `git push --tags`.
