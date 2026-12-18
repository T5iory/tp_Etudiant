# Journal de bord individuel

**Nom et prénom :** RAVELOMANANTSOA Ny Sanda Itokiana
**Numéro étudiant :** ETU004364
**Binôme avec :** ANDRIAMANANTENASOA Tsiory Niry-Avo (ETU003957)

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 11h06 | Préparation | P2 : clone du dépôt, `composer install`, serveur lancé ; ajout de la to-do list | `85ed29b` | Page d'accueil affichée sur `localhost:8000`, dépôt ouvert en navigation privée | |
| 2 | 18/12 11h09 | Préparation | P4 : copie des modèles en `journal-ETU004364.md` et `journal-ia-ETU004364.md` | `decae7c` | — | |
| 3 | 18/12 11h35 | 1 | N1.5 et P5 : tableau des chevauchements, Questions 1 et 2, répartition et architecture dans `NOTES.md` | `8773090` | Tableau de l'énoncé : 4 cas sur 4 avec `a1 < d2 ET a2 < d1` | Comparaisons strictes : avec `<=`, une arrivée le jour d'un départ serait refusée |
| 4 | 18/12 11h45 | 1 | N1.6 : classe `Disponibilite`, une seule requête SQL qui compte les conflits (réservations `CONFIRMEE` + fermetures) | `65c7a47` | 7 essais de disponibilité du sujet | Pas de boucle PHP, paramètres liés |
| 5 | 18/12 11h48 | 1 | N1.6 : paramètres `:nom` remplacés par des `?` | `51f7dc0` | Mêmes 7 essais | Avec `?`, les valeurs doivent suivre l'ordre de la requête |
| 6 | 18/12 11h59 | 1 | N1.7 : paramètre `$idIgnore` pour ignorer une réservation précise (`id != ?`) | `48006f5` | Ylang 11 → 13 janvier : occupé, libre en ignorant la réservation de Rakoto | Valeur par défaut 0 : aucune réservation ignorée (les numéros commencent à 1) |
| 7 | 18/12 12h06 | 1 | N1.8 : script `tests/test-disponibilite.php` et correction de l'ordre des paramètres | `55946e5` | 8 / 8 essais réussis (7 du sujet + ignorer une réservation) | Bogue : après le déplacement de `id != ?` dans la requête, le tableau d'`execute` n'était plus dans le même ordre : 4 essais sur 8 échouaient |

## Relectures croisées

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | | | |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | |
| 2 | | |
| 3 | | |
