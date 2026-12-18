# Journal d'usage de l'IA individuel

**Nom et prénom :** RAVELOMANANTSOA Ny Sanda Itokiana
**Numéro étudiant :** ETU004364
**Binôme avec :** ANDRIAMANANTENASOA Tsiory Niry-Avo (ETU003957)

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 12h05 | Claude Code, Claude Opus 5.5 | Le test de disponibilité (N1.8) échouait sur 4 essais sur 8 : trouver l'erreur | Gardée | Après mon déplacement de `id != ?` à la fin du `WHERE`, les valeurs d'`execute` n'étaient plus dans l'ordre des `?` : tableau remis dans le bon ordre (`$idBungalow, $depart, $arrivee, $idIgnore`) | `php tests/test-disponibilite.php` : 8 / 8 | `55946e5` |

## Bilan personnel

*(Brouillon à reformuler avec vos propres mots.)*

1. Avec des `?`, l'ordre des valeurs dans `execute` doit suivre exactement l'ordre des `?` dans la requête. En déplaçant une condition, j'ai cassé 4 essais sans aucun message d'erreur : seul le script de test l'a montré.
2. Deux séjours se chevauchent si `a1 < d2 ET a2 < d1`, avec `<` strict car le jour du départ n'est pas une nuit. Une seule requête SQL suffit, sans boucle PHP.
3. J'ai demandé à l'IA un code simple (`if / else`, `for`, pas de raccourcis) pour pouvoir l'expliquer en séance.

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
