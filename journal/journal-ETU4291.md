# Journal de bord individuel

**Nom et prénom :** ANDRIAMAHERISON Fandresena Hajasoa Loic
**Numéro étudiant :** ETU004291
**Binôme avec :** HAJANIRIVO Miranto Christinah (ETU004290)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | *(exemple)* 18/12 10h50 | 1 | Contrôle de capacité (R3) | `a1b2c3d` | Vanille 2/5 : refus | Oubli de l'arrondi supérieur, corrigé |
| 1 |18/12/2026 | 1 | Disponnibilite (R2) | `10eee3c` | Ylang 14→16 janvier 2027 : occupé (séjour de Rasoa) (attendu : occupé, obtenu : occupé)/Ylang 13→15 janvier 2027 : occupé (attendu : occupé, obtenu : occupé)/Ylang 12→16 janvier 2027 : occupé (attendu : occupé, obtenu : occupé)/Ylang 16→18 janvier 2027 : libre (arrivée le jour d'un départ) (attendu : libre, obtenu : libre)/Vanille 2→4 mars 2027 : occupé (fermeture) (attendu : occupé, obtenu : occupé)/Vanille 27 février→1er mars 2027 : libre (départ le jour de la fermeture) (attendu : libre, obtenu : libre)/Vanille 8→10 mars 2027 : libre (arrivée le jour de la réouverture) (attendu : libre, obtenu : libre) /Ylang 14→16 janvier 2027 en ignorant la réservation de Rasoa : libre (attendu : libre, obtenu : libre) | deux séjours se chevauchent si arrivee1 < depart2 ET depart1 > arrivee2. On n'utilise jamais <=, sinon un départ et une arrivée le même jour seraient refusés |
| 2 | 18/12 14h00 | 2 | R8 Remise de longue durée (R8) | `179b41c` |  | aucun |
| 3 | 18/12 14h01 | 2 | R9 Remise de fidélité (R9) | `e345bcc` | | |
| 4 | 18/12 14h01 | 2 | Choix de la remise la plus forte (R10) | `3150632` | | |
| 5 | 18/12 14h02 | 2 | Taxe de séjour (R11) | `9a559fe` | | aucun |
| 6 | 18/12 14h03 | 2 | Acompte (R12) | `009476c` | | aucun |
| 7 | 18/12 14h59 | 2 | refactoirsation fonction Devis et methode courte | `91b6ea3` | | aucun |
| 8 | 18/12 15h50 | 2 | R15 Réservation sure | `0043ed0` | | aucun |


## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | 98c8dd6 | aucun | b3d237e |
| 2 | fcff09e | aucun | 91b6ea3q |
| 3 | 1f135cb | aucun | 3751c48 |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | 0472255 |
| 2 | `niveau-2` | 3e15d3c |
| 3 | `niveau-3` | 3751c48 |
