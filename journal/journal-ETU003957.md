# Journal de bord individuel

**Nom et prénom :** ANDRIAMANANTENASOA Tsiory Niry-Avo
**Numéro étudiant :** ETU003957
**Binôme avec :** RAVELOMANANTSOA Ny Sanda Itokiana (ETU004364)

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
| 1 |18/12 11h57 |1 |Controle des dates |`b0857f0` |date arrivee vide, date arrivee < date depart , date arrivee == date depart | |
| 2 |18/12 12h18 |1 |Controle de capacite |`0eeb16f` |date = 2026-12-20 → 2026-12-22;  2 adultes/3 enfants;  3 adultes, 3 enfants; 0 adulte, 2 enfants; 2026-12-20 → 2027-02-01 (43 nuits);  0 adulte + 6 enfants + 40 nuits; arrivée vide + 0 adulte | |
| 3 |18/12 12h38 |1 | enchainement des controles, affichage liste des refus ou demande acceptable|`2a2465c` | entree un bungalow deja occupe dans la liste des Reservations | |
| 4 |18/12 13h02 |2 |  Classe de saison|`e4ce80e` | entree des dates entre les saisons ,test realiser a partir de test_saison.php | |
| 5 |18/12 13h26 |2 |  prix d'une nuit|`35aca26` |  test_tarif.php | |
| 6 |18/12 13h33 |2 |  Séjour minimal|`fe3210d` |  test_minimal.php | |
| 7 |18/12 13h52 |2 |  séjour minimal puis devis complet|`a3feb67` |  insertion demande de sejour | |
| 8 |18/12 14h12 |2 | Table de décision de l'annulation|`7ae1706` | |
| 9 |18/12 14h18 |2 | Classe d'annulation| `eede111`| test_annulation.php| |
| 10 |18/12 14h26 |2 | Route POST /annuler/@id : refus| `2ff63cc`| test sur interface bouton annuler si remplis les conditions il y a succes| |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | | | |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` |`2a2465c` |
| 2 | `niveau-2` | |
| 3 | `niveau-3` |`8121670` |
