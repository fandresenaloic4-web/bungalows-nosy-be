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
| 1 |18/12 12h04|1|creation du montant.php|8a00177| `arrondiPourcentage(1332000,10)=133200` ; `arrondiAuMilleSuperieur(183600)=184000` | Calcul entier (sans virgule), arrondi 0,5 vers le haut. |
| 2 |18/12 12h015|1|Creation du Valitdation date R1 |e2645ba|arrivee=30/01/2027, depart=2027-01-31, jour=2027-01-05 :refuses| Format non AAAA-MM-JJ rejeté.|
| 3 |18/12 12h039|1|Creation du Valitdation capacite R3|523fe8f| adultes=1, enfants=0, capacite=2 :valide| Cas simple.|
|4|18/12 13h1|1|Creation Validation Duree R4 |841608e| `2027-01-01→2027-01-31` (30 nuits) : valide ; `2027-01-01→2027-02-01` (31 nuits) : refus ; adultes=0 : refus | 30 nuits autorisées, 31 refusées ; au moins 1 adulte requis. |
|5|18/12 14h00|2|creation des saisons R5|c5cdce9| `2027-07-15`=150, `2027-09-15`=150, `2027-01-05`=150, `2027-05-01`=120, `2027-09-16`=120, `2027-01-06`=100, `2027-12-14`=100 | Bornes incluses ; haute 15/07-15/09 et 15/12-05/01. |
|6|18/12 14h15|2|creation des tarifs R6|39ea130| Base 120000 Ar : `2027-01-15` (ven. basse)=144000 ; `2027-07-16` (ven. haute)=216000 ; `2027-07-15` (jeu. haute)=180000 | Week-end (ven/sam) +20% multiplié avec la saison ; arrondi entier 0,5 vers le haut. |
|7|18/12 14h30|2|creation des tarifs nuits R7|348407e| `2026-12-24→2026-12-27` min=5 ; `2027-07-14→2027-07-16` min=3 ; `2027-12-20→2027-12-23` min=3 | 24-01/01 => 5 nuits ; nuit haute hors fêtes => 3 ; le 20/12 est en haute saison (donc 3, pas 1). |
|8|18/12 14h45|2| Creation comptage partie R9 |fcff09e| `rakoto@exemple.mg` au `2027-01-05` => 2 séjours ; `RAKOTO@EXEMPLE.MG` => 2 ; `faly@exemple.mg` => 5 ; inconnu => 0 | Comptage seul (pas la remise) : CONFIRMEE, départ <= date du jour, email normalisé (trim+minuscules). |
|9|18/12 15h40|3|creation Pénalité d'annulation R13 |b328a24|
|10|18/12 16h04|3|creation du Haute saison R14|44a3aa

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

git tag -a niveau-2 791fde2 -m "Validation du niveau 1"
