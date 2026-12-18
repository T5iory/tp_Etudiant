# Journal d'usage de l'IA individuel

**Nom et prénom :** RAVELOMANANTSOA Ny Sanda Itokiana
**Numéro étudiant :** ETU004364
**Binôme avec :** ANDRIAMANANTENASOA Tsiory Niry-Avo (ETU003957)

## Journal

| N° | Heure | Outil et modèle             | Demande (résumé en une phrase)                                                                                 | Réponse : gardée, modifiée ou rejetée | Vos modifications                                                                                                                                                                                                 | Vérification faite (jeu d'essai, relecture)                                                                                                                      | Hash du commit |
| --- | ----- | ---------------------------- | ---------------------------------------------------------------------------------------------------------------- | ----------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------- |
| 1   | 12h05 | Claude Code, Claude Opus 5.5 | Le test de disponibilité (N1.8) échouait sur 4 essais sur 8 : trouver l'erreur                                 | Modifié                                  | Après mon déplacement de `id != ?` à la fin du `WHERE`, les valeurs d'`execute` n'étaient plus dans l'ordre des `?` : tableau remis dans le bon ordre (`$idBungalow, $depart, $arrivee, $idIgnore`) | `php tests/test-disponibilite.php` : 8 / 8                                                                                                                      | `55946e5`    |
| 2   | 13h15 | Claude Code, Claude Opus 5.5 | Requête SQL qui compte les séjours terminés d'un client, courriel nettoyé, date du jour en paramètre (N2.7) | Gardée                                   | —                                                                                                                                                                                                                | Faly 5 séjours, Rakoto 2, ` FALY@Exemple.MG` nettoyé, départ le jour même compté, séjour annulé non compté : `tests/test-fidelite.php` 11 / 11        | `99b5981`    |
| 3   | 13h40 | Claude Code, Claude Opus 5.5 | Acompte : 30 % du net arrondi au millier supérieur, sans `float`, plafonné au net (N2.9)                     | Gardée                                   | —                                                                                                                                                                                                                | Formule `intdiv($net * 30 + 99999, 100000) * 1000` vérifiée sur les exemples A à H ; plafond avec un net de 500 Ar : `tests/test-taxe-acompte.php` 17 / 17 | `0b3f9db`    |
| 4   | 14h05 | Claude Code, Claude Opus 5.5 | Transaction sûre : `BEGIN IMMEDIATE`, vérification puis insertion, `COMMIT` ou `ROLLBACK` dans tous les cas avec `try/finally` (N3.6) | Gardée | — | Succès, refus et exception : la transaction est toujours fermée, `tests/test-reservation.php` 12 / 12 | `0015392` |
| 5   | 14h20 | Claude Code, Claude Opus 5.5 | Preuve de concurrence avec deux connexions sur le même fichier SQLite (N3.8) | Gardée | — | `php concurrence.php` : double réservation sans verrou, second client bloqué (« database is locked ») puis refusé avec la méthode protégée | *à compléter* |

## Bilan personnel

*(Brouillon à reformuler avec vos propres mots.)*

1. Avec des `?`, l'ordre des valeurs dans `execute` doit suivre exactement l'ordre des `?` dans la requête. En déplaçant une condition, j'ai cassé 4 essais sans aucun message d'erreur : seul le script de test l'a montré.
2. Deux séjours se chevauchent si `a1 < d2 ET a2 < d1`, avec `<` strict car le jour du départ n'est pas une nuit. Une seule requête SQL suffit, sans boucle PHP.
3. J'ai demandé à l'IA un code simple (`if / else`, `for`, pas de raccourcis) pour pouvoir l'expliquer en séance.

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
