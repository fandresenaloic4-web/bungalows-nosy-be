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
| 1 |18/12 12h04|1|creation du montant.php|8a00177| | |
| 2 |18/12 12h015|1|Creation du Valitdation date R1 |e2645ba|arrivee=30/01/2027, depart=2027-01-31, jour=2027-01-05 :refuses| Format non AAAA-MM-JJ rejeté.|
| 3 |18/12 12h039|1|Creation du Valitdation capacite R3|523fe8f| adultes=1, enfants=0, capacite=2 :valide| Cas simple.|
|4|18/12 13h1|1|Creation Validation Duree R4 |841608e|
|5|18/12 14h00|2|creation des saisons R5|c5cdce9|
|6|18/12 14h15|2|creation des tarifs R6|39ea130|
|7|18/12 14h30|2|creation des tarifs nuits R7|348407e|
|8|18/12 14h45|2| Creation comptage partie R9 | 

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 |10eee3c| aucun | e28fefb|
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | 791fde2 |
| 2 | `niveau-2` | |
| 3 | `niveau-3` | |

git tag -a niveau-1 791fde2 -m "Validation du niveau 1"