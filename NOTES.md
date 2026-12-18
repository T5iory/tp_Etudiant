# Notes du binôme

**Binôme :** Tsiory Niry-Avo ANDRIAMANANTENASOA (ETU003957) et RAVELOMANANTSOA Ny Sanda Itokiana (ETU004364)

**Groupe / classe :** A

## Répartition du travail

| Niveau | Personne A                                                                 | Personne B                                                                                |
| ------ | -------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------- |
| 1      | Validation de la demande (R1, R3, R4) et route `POST /devis`             | Disponibilité (R2) : requête SQL, option « ignorer une réservation »                 |
| 2      | Saisons, week-end, séjour minimal (R5 à R7), devis complet dans la route | Remises, taxe, acompte (R8 à R12)                                                        |
| 3      | Annulation (R13, R14) : classe et route `POST /annuler/@id`              | Réservation sûre (R9, R15) : transaction, route `POST /reserver`, `concurrence.php` |
| Bonus  | Bonus A : prochaine arrivée libre                                         | Bonus B : déclencheur SQL                                                                |

Chaque niveau se termine par une relecture croisée, notée dans les journaux.

## Architecture choisie

Classes dans `src/` (espace de noms `Bungalows`), à ajuster selon le code réellement écrit :

- `Base` : connexion SQLite (fournie).
- `Dates` : outils de dates (fournie).
- `Validation` : dates, capacité, durée, adulte (R1, R3, R4).
- `Disponibilite` : une requête SQL qui compte les conflits, avec option pour ignorer une réservation (R2).
- `Saison` : coefficient 150 / 120 / 100 d'une nuit, test « haute saison » (R5).
- `Tarif` : prix d'une nuit, liste des nuits avec leur prix, séjour minimal (R6, R7).
- `Remises` : longue durée, fidélité, choix de la plus forte (R8 à R10).
- `Devis` : assemble sous-total, remise, net, taxe, total et acompte (R11, R12).
- `Annulation` : pénalité par palier, remboursement, reste dû (R13, R14).
- `Reservation` : vérification et insertion dans une transaction `BEGIN IMMEDIATE` (R15).

Les routes de `public/index.php` restent courtes : elles appellent ces classes et passent `resultat`, `message` et `saisie` à la page. La date du jour est toujours un paramètre des méthodes.

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite                                                                                   | Décision prise                                                                                                           | Comment vérifié                                                            |
| --- | -------- | -------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------- |
| 1   | R2       | Arrivée le jour d'un départ (Ylang 16 → 18 janvier après le séjour 14 → 16)            | Accepté : la condition de conflit est `arrivée < départ_existant ET départ > arrivée_existante`, avec `<` strict | Jeu d'essai du niveau 1 : 16 → 18 accepté, 14 → 16 refusé (à confirmer) |
| 2   | R1       | 30 février 2027, ou `2027-2-5`                                                            | Date invalide : on relit la date et on compare avec le texte d'origine ; seul ce refus s'affiche                          | `curl` avec ces valeurs (à confirmer)                                     |
| 3   | R3       | 2 adultes + 1 enfant dans Ylang (2 places) ; 2 adultes + 4 enfants dans Vanille (4 places)   | Places = adultes + enfants/2 arrondi au supérieur, en entiers : le premier est refusé, le second accepté               | Jeux d'essai capacité du niveau 1 (à confirmer)                            |
| 4   | R7       | Vanille 14 → 16 juillet 2027 : les nuits sont le 14 et le 15, le départ n'est pas une nuit | La nuit du 15 est de haute saison, donc 3 nuits minimum : refus (2 nuits)                                                 | Jeu d'essai séjour minimal du niveau 2 (à confirmer)                       |
| 5   | R9       | `faly@exemple.mg` (5 séjours terminés) pour 13 → 18 juillet 2027                        | Fidélité non applicable (nuit de haute saison), donc aucune remise                                                      | Exemple E : net 1 350 000 (à confirmer)                                     |
| 6   | R11      | Séjour de 14 nuits (exemple F)                                                              | Taxe sur 7 nuits seulement : 2 adultes × 2 000 × 7 = 28 000 Ar                                                          | Exemple F (à confirmer)                                                     |
| 7   | R12      | Arrivée dans moins de 7 jours (exemple G)                                                   | Acompte = net entier ; sinon 30 % arrondi au millier supérieur, plafonné au net                                         | Exemple G avec date du jour 2027-02-26 (à confirmer)                        |

## Table de décision de l'annulation

Pénalité en pourcentage du **net**. En haute saison (nuit d'arrivée de coefficient 150), les seuils en jours sont doublés.

| Jours avant l'arrivée | Hors haute saison                           | Haute saison                                 |
| ---------------------- | ------------------------------------------- | -------------------------------------------- |
| Palier 1               | 14 jours ou plus : 0 %                      | 28 jours ou plus : 0 %                       |
| Palier 2               | 7 à 13 jours : 30 %                        | 14 à 27 jours : 30 %                        |
| Palier 3               | 2 à 6 jours : 70 %                         | 4 à 13 jours : 70 %                         |
| Palier 4               | 0 ou 1 jour, ou arrivée dépassée : 100 % | 0 à 3 jours, ou arrivée dépassée : 100 % |

Formules : pénalité arrondie à l'ariary le plus proche (0,5 vers le haut) ; remboursement = max(0, versé − pénalité) ; reste dû = max(0, pénalité − versé).

Cas de test aux bornes de chaque palier :

- hors haute saison : 14, 13, 7, 6, 2, 1, 0 jours et une arrivée dépassée ;
- haute saison : 28, 27, 14, 13, 4, 3, 0 jours.

## Réponses aux questions

**Question 1.** Deux séjours `[a1, d1)` et `[a2, d2)` se chevauchent si et seulement si `a1 < d2 ET a2 < d1`. Le départ n'est pas une nuit, donc la borne de fin est exclue.

| Période 1       | Période 2       | Chevauchement ?        |
| ---------------- | ---------------- | ---------------------- |
| 10 → 14 janvier | 14 → 16 janvier | Non (14 < 14 est faux) |
| 10 → 14 janvier | 13 → 15 janvier | Oui                    |
| 10 → 20 janvier | 12 → 13 janvier | Oui                    |
| 10 → 12 janvier | 10 → 12 janvier | Oui                    |

**Question 2.** Le client qui part libère le bungalow le matin du jour J, et le suivant arrive le soir de ce même jour : la nuit du jour J est libre. Exemple : un client quitte la chambre d'hôtel à 10 h, le ménage est fait, un autre client s'installe à 15 h. Refuser cette arrivée laisserait le bungalow vide à chaque rotation, donc un manque à gagner pour la gérante.

**Question 3.** « Non cumulable » (R10) : plusieurs remises existent, mais on n'applique que la plus forte. Dans l'exemple C, la fidélité de 8 % est possible mais écartée au profit de la longue durée à 10 %. « Non applicable » (R9) : la condition n'est pas remplie, donc la remise n'existe pas. Dans l'exemple E, une nuit est de haute saison, donc la fidélité n'est jamais calculée, même avec 5 séjours terminés. En code : R9 filtre d'abord les remises possibles, puis R10 choisit la plus forte parmi elles.

**Question 4.** R11 limite la taxe de séjour aux **7 premières nuits** : au-delà, les nuits ne sont plus taxées. L'exemple F a 14 nuits et 2 adultes, donc seules 7 nuits comptent : 2 adultes × 2 000 Ar × 7 nuits = 28 000 Ar (et non 2 × 2 000 × 14 = 56 000 Ar). C'est le même montant que l'exemple B (7 nuits) ou G (10 nuits). La taxe n'est pas non plus remisée : la remise de 15 % de l'exemple F ne la change pas. Vérifié par `php tests/test-taxe-acompte.php` et `php tests/test-exemples-niveau2.php`.

**Question 5.** Seule la nuit d'arrivée décide de la saison. Le 14 juillet est en saison moyenne : les seuils restent normaux, et 13 jours avant tombent dans le palier 7 à 13 jours, donc 30 %. Le 15 juillet est en haute saison : les seuils sont doublés, et 13 jours avant tombent dans le palier 4 à 13 jours, donc 70 %. En haute saison, la gérante ne revend pas le bungalow, d'où la sévérité.

**Question 6.** Un `DELETE` supprimerait l'historique. On perdrait par exemple la pénalité et le remboursement calculés (la trace de l'argent dû ou rendu) et la date d'annulation (la preuve en cas de litige). On perdrait aussi le fait que le séjour a existé, utile pour les statistiques de la gérante. La suppression logique (`ANNULEE`) garde tout cela et libère quand même le bungalow.

**Question 7.** Séquence qui produit une double réservation sans verrou :

| Temps | Client 1                           | Client 2                                      |
| ----- | ---------------------------------- | --------------------------------------------- |
| t1    | Vérifie la disponibilité : libre |                                               |
| t2    |                                    | Vérifie la disponibilité : libre            |
| t3    | Insère sa réservation            |                                               |
| t4    |                                    | Insère sa réservation : double réservation |

Avec `BEGIN IMMEDIATE`, le client 1 prend le verrou d'écriture dès le début de sa transaction. Le client 2 ne peut pas démarrer la sienne (il attend ou reçoit « base verrouillée ») tant que le client 1 n'a pas fait `COMMIT`. Quand le client 2 peut enfin vérifier, il voit la réservation du client 1 et est refusé. La vérification et l'insertion forment ainsi un bloc indivisible.

Même séquence avec `Reservation::enregistrer` :

| Temps | Client 1 | Client 2 |
| ----- | -------- | -------- |
| t1 | `BEGIN IMMEDIATE` : prend le verrou d'écriture | |
| t2 | Vérifie la disponibilité : libre | `BEGIN IMMEDIATE` : bloqué, attend le verrou |
| t3 | Insère sa réservation, `COMMIT` : libère le verrou | (attend toujours) |
| t4 | | Obtient le verrou, vérifie : occupé, `ROLLBACK`, refus |

Un simple `BEGIN` ne suffirait pas : en SQLite, il ne prend le verrou d'écriture qu'au premier `INSERT`. Les deux clients pourraient donc encore vérifier en même temps et voir « libre » tous les deux. `IMMEDIATE` prend le verrou **avant** la vérification. Démontré par `php concurrence.php` : (a) sans verrou, 2 réservations pour le même séjour ; (b) avec la méthode protégée, le client 2 est bloqué (« database is locked ») puis refusé, 1 seule réservation.

**Question bonus** (si le bonus B est traité). Non, le déclencheur ne rend pas `BEGIN IMMEDIATE` inutile. Le déclencheur est le dernier filet : même un `INSERT` écrit à la main est contrôlé. Mais il ne protège que contre le chevauchement et réagit par une erreur au dernier moment. `BEGIN IMMEDIATE` garantit que tout le déroulé (contrôles, calcul du devis, insertion) se fait sur un état stable et permet un refus propre côté application. Les deux se complètent (défense en profondeur).

## Bogue le plus instructif

*À compléter avec un vrai bogue rencontré pendant le TP, en cinq lignes :*

1. Symptôme : ce qu'on a observé à l'écran ou dans le test.
2. Cause : la ligne ou la règle mal comprise.
3. Piste fausse suivie avant de trouver (facultatif).
4. Correction : ce qui a été changé, avec le hash du commit.
5. Leçon : le test qui l'aurait détecté plus tôt.


## N3.1 : table de décision de l'annulation (R13, R14)

Variables :
- j = Dates::ecartJours(date d'annulation, arrivée) : jours avant l'arrivée
  (négatif si l'arrivée est dépassée)
- haute = Saison::coefficient(nuit d'arrivée) === 150
  (seule la nuit d'arrivée compte, pas le reste du séjour)
- base de la pénalité = net de la réservation
- pénalité = arrondi(net × pourcentage / 100), 0,5 vers le haut

Refus avant tout calcul : réservation inconnue, déjà ANNULEE,
date d'annulation >= date de départ (séjour terminé).

| Palier | Hors haute saison (j) | Haute saison (j) | Pénalité |
|---|---|---|---|
| 1 | j >= 14       | j >= 28        | 0 %   |
| 2 | 7 <= j <= 13  | 14 <= j <= 27  | 30 %  |
| 3 | 2 <= j <= 6   | 4 <= j <= 13   | 70 %  |
| 4 | j <= 1        | j <= 3         | 100 % |

(le palier 4 inclut j négatif : arrivée dépassée mais départ pas encore atteint)

Résultats :
- remboursement = max(0, versé - pénalité)
- reste dû      = max(0, pénalité - versé)

Exemples aux bornes (net 456 000, versé 137 000, Ylang 10 → 14 janv. 2027, hors haute) :
| Annulation | j | Palier | Pénalité | Remboursement | Reste dû |
|---|---|---|---|---|---|
| 27 déc. 2026 | 14 | 1 | 0 | 137 000 | 0 |
| 3 janv. 2027 | 7  | 2 | 136 800 | 200 | 0 |
| 5 janv. 2027 | 5  | 3 | 319 200 | 0 | 182 200 |

Exemples haute saison (Vanille 10 → 15 août 2027, net 1 458 000, versé 438 000) :
| Annulation | j | Palier | Pénalité | Remboursement | Reste dû |
|---|---|---|---|---|---|
| 13 juil. 2027 | 28 | 1 | 0 | 438 000 | 0 |
| 28 juil. 2027 | 13 | 3 | 1 020 600 | 0 | 582 600 |
| 6 août 2027    | 4  | 3 | 1 020 600 | 0 | 582 600 |
| 7 août 2027    | 3  | 4 | 1 458 000 | 0 | 1 020 000 |