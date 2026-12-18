# Journal d'usage de l'IA individuel

**Nom et prénom :** HAJANIRIVO Miranto Christinah
**Numéro étudiant :** ETU004290
**Binôme avec :** ANDRIAMAHERISON Fandresena Hajasoa Loic (ETU004291)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | *(exemple)* 11h10 | Assistant X, modèle Y | Condition de chevauchement de deux périodes | Modifiée | `<=` remplacé par `<` après le tableau à la main | Tableau de l'énoncé : 4 cas sur 4 | `a1b2c3d` |
| 1 | 13h00 | ChatGPT | Créer une fonction de validation des dates R1 | Modifiée | `Dates::lire()` utilisée ; `dateJour` passé en paramètre ; comparaison `$arrivee < $dateJour` | 30/01/2027 : refus ; arrivée le jour même : accepté | `e2645ba` |
| 2 | 13h05 | ChatGPT | Créer une fonction de validation de capacité R3 | Gardée | Aucune modification de la logique | Vanille 2/5 : refus ; Vanille 2/4 : accepté | `523fe8f` |
| 3 | 13h10 | ChatGPT | Créer une fonction de validation de durée R4 | Modifiée | Validation stricte avec `Dates::lire()` et `Dates::ecartJours()` | 10/01→10/02 : refus ; 0 adulte : refus | `841608e` |
| 4 | 14h00 | ChatGPT | Créer la classe des saisons R5 | Modifiée | Constantes nommées pour les coefficients 100/120/150 et les bornes incluses | 15/07=150 ; 05/01=150 ; 14/12=100 | `c5cdce9` |
| 5 | 14h22 | ChatGPT | Corriger les fonctions de tarification R6 | Gardée | Week-end vendredi/samedi multiplié avec la saison ; arrondi avec `intdiv()` | 04/02=180 000 ; 05/02=216 000 ; 16/07=324 000 | `39ea130` |
| 6 | 14h30 | ChatGPT | Ajouter le séjour minimal R7 | Gardée | Priorité fêtes (5 nuits), puis haute saison (3 nuits), puis 1 nuit | 24→27 déc : refus ; 14→16 juil : refus ; 20→23 déc : accepté | `348407e` |
| 7 | 14h45 | OpenCode, Big Pickle | Faire le comptage R9 et compléter la route `/devis` | Modifiée | `Clients::nbSejoursTermines()` avec email normalisé ; route ordonnée validation → disponibilité → séjour minimal → devis | Rakoto : 2 séjours ; Faly : 5 séjours ; devis Ylang valide | `fcff09e`, `91b6ea3` |
| 8 | 15h40 | OpenCode, Big Pickle | Implémenter la pénalité d'annulation R13 | Modifiée | Seuils 14/7/2 jours ; arrondi via `Montant::arrondiPourcentage()` | 27/12 : 0 ; 03/01 : 136 800 ; 05/01 : 319 200 | `b328a24` |
| 9 | 16h04 | OpenCode, Big Pickle | Vérifier et corriger le doublement des seuils R14 | Modifiée | Seule la nuit d'arrivée est testée avec `Saison::coefficient()` ; seuils doublés en haute saison | 28 j : 0 ; 13 j : 1 020 600 ; 3 j : 1 458 000 | `44a3aa9` |
| 10 | 16h30 | OpenCode, Big Pickle | Compléter l'annulation : remboursement, reste dû, suppression logique et route | Modifiée | `Annulation::annuler()` met `ANNULEE`, `penalite`, `remboursement`, `annulee_le` ; refus inconnu/déjà annulé/départ passé | Déjà annulée : refus ; date ≥ départ : refus | `1f135cb`, `17a5326` |
| 11 | 16h50 | OpenCode, Big Pickle | Implémenter le Bonus A : prochaine arrivée libre | Modifiée | `ProchaineArrivee::chercher()` sur 365 jours ; formulaire et route ajoutés à la page | Ylang dès 13/01 : 16/01 ; Vanille dès 01/03 : 08/03 | `5b22dc3` |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : elle avait proposé une date inexistante (`2027-02-30`) acceptée par `DateTime::createFromFormat()` ; je l'ai repéré avec un jeu d'essai et j'ai remplacé le contrôle par `Dates::lire()`.
2. Une chose comprise grâce à elle : l'architecture du projet impose une classe par fichier dans `src/`, le namespace `Bungalows`, des méthodes pures et la date du jour toujours passée en paramètre.
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : R14, car les seuils sont doublés uniquement si la nuit d'arrivée est en haute saison ; le reste du séjour ne compte pas.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
