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
| 1 | 13h00|chatgpt|peux tu me creer une fonction valides dates |modifer|utiliser les fonctions deja utiliser dans le dates.php et signature devenue validerDates(string $arrivee, string $depart, string $dateJour): array; comparaison  $arrivee < $dateJour; validation aussi de $dateJour (date réelle). Le jour même reste accepté (< et non <=). | | |
| 2 | 13h05 |chatgpt | creer une fonction validerCapacite|garde| | | |
| 3 |13h10|chatgpt| creer fonction validerduree| modife| validation stricte via Dates::lire() (refuse les dates inexistantes), calcul des nuits via Dates::ecartJours(); refus si $nuits > 30 (30 nuits autorisées). Le contrôle départ <= arrivée est conservé en garde.| | |
|4|14h00|chagpt|creer une classe saison pour avec confiburation des tarifs nuits|garde|||| 
|5|14h22|chatgpt|corrige ces fontions estnuits dans ce tarif|gardee|||||
|6|16h30|changpt|implements la page prochaineArrive|gardee|||
## Bilan personnel (trois à cinq lignes)
1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré :
2. Une chose comprise grâce à elle :
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle :

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
