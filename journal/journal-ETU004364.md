# Journal de bord individuel

**Nom et prénom :** RAVELOMANANTSOA Ny Sanda Itokiana
**Numéro étudiant :** ETU004364
**Binôme avec :** ANDRIAMANANTENASOA Tsiory Niry-Avo (ETU003957)

## Journal

| N° | Date et heure | Niveau       | Tâche réalisée                                                                                                          | Hash du commit | Jeu d'essai vérifié                                                                                             | Remarque                                                                                                                                                |
| --- | ------------- | ------------ | -------------------------------------------------------------------------------------------------------------------------- | -------------- | ----------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------- |
| 1   | 18/12 11h06   | Préparation | P2 : clone du dépôt, `composer install`, serveur lancé ; ajout de la to-do list                                       | `85ed29b`    | Page d'accueil affichée sur `localhost:8000`, dépôt ouvert en navigation privée                             |                                                                                                                                                         |
| 2   | 18/12 11h09   | Préparation | P4 : copie des modèles en `journal-ETU004364.md` et `journal-ia-ETU004364.md`                                         | `decae7c`    | —                                                                                                                |                                                                                                                                                         |
| 3   | 18/12 11h35   | 1            | N1.5 et P5 : tableau des chevauchements, Questions 1 et 2, répartition et architecture dans `NOTES.md`                  | `8773090`    | Tableau de l'énoncé : 4 cas sur 4 avec `a1 < d2 ET a2 < d1`                                                   | Comparaisons strictes : avec `<=`, une arrivée le jour d'un départ serait refusée                                                                  |
| 4   | 18/12 11h45   | 1            | N1.6 : classe `Disponibilite`, une seule requête SQL qui compte les conflits (réservations `CONFIRMEE` + fermetures) | `65c7a47`    | 7 essais de disponibilité du sujet                                                                               | Pas de boucle PHP, paramètres liés                                                                                                                    |
| 5   | 18/12 11h48   | 1            | N1.6 : paramètres `:nom` remplacés par des `?`                                                                       | `51f7dc0`    | Mêmes 7 essais                                                                                                   | Avec `?`, les valeurs doivent suivre l'ordre de la requête                                                                                           |
| 6   | 18/12 11h59   | 1            | N1.7 : paramètre `$idIgnore` pour ignorer une réservation précise (`id != ?`)                                       | `48006f5`    | Ylang 11 → 13 janvier : occupé, libre en ignorant la réservation de Rakoto                                     | Valeur par défaut 0 : aucune réservation ignorée (les numéros commencent à 1)                                                                      |
| 7   | 18/12 12h06   | 1            | N1.8 : script `tests/test-disponibilite.php` et correction de l'ordre des paramètres                                    | `55946e5`    | 8 / 8 essais réussis (7 du sujet + ignorer une réservation)                                                     | Bogue : après le déplacement de `id != ?` dans la requête, le tableau d'`execute` n'était plus dans le même ordre : 4 essais sur 8 échouaient |
| 8   | 18/12 13h11   | 2            | N2.6 : remise de longue durée `Remises::pourcentageDuree` (10 % dès 7 nuits, 15 % dès 14)                             | `3e77cc1`    | `tests/test-remises.php` : 5 / 5 (3, 6, 7, 13 et 14 nuits écrites à la main)                                  | Tester 14 avant 7, sinon 14 nuits donne 10 %                                                                                                            |
| 9   | 18/12 13h16   | 2            | N2.7 : remise de fidélité, requête SQL des séjours terminés (`sejoursTermines`) et `pourcentageFidelite`          | `99b5981`    | `tests/test-fidelite.php` : 11 / 11 (D, D2, E, courriel en majuscules, départ le jour même, séjour annulé)  | Courriel nettoyé (`trim` + minuscules) ; une seule nuit de haute saison suffit pour écarter la fidélité                                           |
| 10  | 18/12 13h41   | 2            | N2.8 : `Remises::montant` (arrondi à l'ariary) et `remiseRetenue` (la plus forte, égalité : longue durée)          | `0b3f9db`    | `tests/test-remise-retenue.php` : 12 / 12 (arrondis 1,5 → 2 et 1,4 → 1, exemples B à G)                      | Arrondi en entiers : `intdiv(x + 50, 100)`                                                                                                            |
| 11  | 18/12 13h41   | 2            | N2.9 : classe `Devis`, taxe de séjour (`taxe`) et acompte (`acompte`)                                               | `0b3f9db`    | `tests/test-taxe-acompte.php` : 17 / 17 (exemples A à H, arrivée dans 6 et 7 jours, acompte plafonné au net) | Arrivée dans 7 jours pile : 30 % normal (« moins de 7 jours »)                                                                                       |
| 12  | 18/12 13h43   | 2            | N2.10 : vérification de bout en bout des exemples B, C, D, D2, E, F, G (avec `Tarif` de Tsiory)                         | `4d03686`    | `tests/test-exemples-niveau2.php` : 7 / 7                                                                       | Les classes de A et de B fonctionnent ensemble                                                                                                          |
| 13  | 18/12 13h43   | 2            | N2.11 : Questions 3 et 4 dans `NOTES.md`                                                                                 | `4d03686`    | Exemple F : taxe 28 000 Ar (7 nuits taxées sur 14)                                                               |                                                                                                                                                         |
| 14  | 18/12 14h09   | 3            | N3.6 : classe `Reservation::enregistrer` : `BEGIN IMMEDIATE`, vérification puis insertion, `COMMIT` ou `ROLLBACK` (`try/finally`) | `0015392` | `tests/test-reservation.php` : 12 / 12 (succès, même séjour refusé, insertion invalide, recréer après annulation ; transaction toujours fermée) | `BEGIN IMMEDIATE` hors du `try` : s'il échoue, aucune transaction à annuler |
| 15  | 18/12 14h16   | 3            | N3.7 : route `POST /reserver` : contrôles et devis recalculés, net, taxe et acompte (versé) enregistrés | `a0f1d80` | Serveur local : Vanille 10 → 15 août 2027 (net 1 458 000, taxe 20 000, versé 438 000), même séjour refusé, exemple D avec fidélité 8 %, nom et courriel vides refusés | On ne fait pas confiance aux champs cachés du formulaire |
| 16  | 18/12         | 3            | N3.8 : `concurrence.php` : deux connexions SQLite, (a) double réservation sans verrou, (b) second client bloqué puis refusé | *à compléter* | `php concurrence.php` : (a) 2 réservations, (b) « database is locked » puis refus, 1 réservation | Base de test séparée (`data/concurrence.sqlite`), supprimée à la fin |
| 17  | 18/12         | 3            | N3.9 : Question 7 dans `NOTES.md` : séquences sans verrou et avec `BEGIN IMMEDIATE` | *à compléter* | Séquence confirmée par `concurrence.php` | Un simple `BEGIN` ne prend le verrou qu'au premier `INSERT` |
| 18  | 18/12         | 3            | N3.10 : vérification du même séjour réservé deux fois et des séjours terminés (annulé ou futur ne comptent pas) | *à compléter* | `tests/test-niveau3.php` : 11 / 11 | |

## Relectures croisées

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
| ------ | --------- | ------------------------- | -------------------- |
| 1      |           |                           |                      |
| 2      |           |                           |                      |
| 3      |           |                           |                      |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash    |
| ------ | -------------- | ------- |
| 1      | `niveau-1`   |    2a2465c
| 2      | `niveau-2`   | fb1dff7 |
| 3      |     `niveau-3`           |     8121670    |

2a2465c

+24

-6

fb1dff7

+17

-4
