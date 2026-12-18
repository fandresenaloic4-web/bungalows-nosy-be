# Journal de bord individuel

**Nom et prénom :** HAJANIRIVO Miranto Christinah
**Numéro étudiant :** ETU004290
**Binôme avec :** ANDRIAMAHERISON Fandresena Hajasoa Loic (ETU004291)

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
| 1 | 18/12 12h04 | 1 | Création du Montant.php | 8a00177 | 10 % de 1 332 000 : 133 200 | Arrondi entier, 0,5 vers le haut |
| 2 | 18/12 12h15 | 1 | Validation date R1 | e2645ba | 30/01/2027 : refus | Format AAAA-MM-JJ exigé |
| 3 | 18/12 12h39 | 1 | Validation capacité R3 | 523fe8f | Vanille 2/5 : refus | Arrondi supérieur des enfants respecté |
| 4 | 18/12 13h10 | 1 | Validation durée et adultes R4 | 841608e | 10/01→10/02 : refus ; 0 adulte : refus | 30 nuits max, 1 adulte minimum |
| 5 | 18/12 14h00 | 2 | Saisons R5 | c5cdce9 | 15/07=150 ; 05/01=150 ; 14/12=100 | Bornes incluses respectées |
| 6 | 18/12 14h15 | 2 | Week-end R6 | 39ea130 | 04/02=180 000 ; 05/02=216 000 ; 16/07=324 000 | Majoration multipliée avec la saison |
| 7 | 18/12 14h30 | 2 | Séjour minimal R7 | 348407e | 24→27 déc : refus ; 14→16 juil : refus ; 20→23 déc : accepté | Règle la plus forte appliquée |
| 8 | 18/12 14h45 | 2 | Comptage R9 | fcff09e | Rakoto : 2 séjours ; Faly : 5 séjours | Email normalisé (trim + minuscules) |
| 9 | 18/12 15h40 | 3 | Pénalité R13 | b328a24 | 27/12 : 0 ; 03/01 : 136 800 ; 05/01 : 319 200 | Remboursement et reste dus calculés |
| 10 | 18/12 16h04 | 3 | Haute saison R14 | 44a3aa | 13/07 : 0 ; 28/07 : 1 020 600 ; 07/08 : 1 458 000 | Seuils doublés, nuit d'arrivée seule |
| 11 | 18/12 16h30 | Bonus | Prochaine arrivée libre | 5b22dc3 | Ylang dès 13/01 : 16/01 ; Vanille dès 01/03 : 08/03 | Recherche sur un an, `estLibre()` |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 |10eee3c| aucun | e28fefb|
| 2 |b328a24| aucun|d05f254|
| 3 | 17a5326 | aucun |1f135cb |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | 0472255 |
| 2 | `niveau-2` | 3e15d3c |
| 3 | `niveau-3` | 3751c48 |
