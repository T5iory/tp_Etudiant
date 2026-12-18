# Journal d'usage de l'IA individuel

**Nom et prénom :** ANDRIAMANANTENASOA Tsiory Niry-Avo
**Numéro étudiant :** ETU003957
**Binôme avec :** RAVELOMANANTSOA Ny Sanda Itokiana (ETU004364)

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
| --- | --- | --- | --- | --- | --- | --- | --- |
| 1 | 12h38 | Claude (chat claude.ai), Claude Sonnet 5.5 | Route `POST /devis` : enchaîner les contrôles (dates, capacité, durée, adulte) et appeler la disponibilité de B (N1.1 à N1.3) | Modifiée | La première version appelait `Disponibilite::estLibre` en statique. Après lecture de la classe de B (instance avec `PDO`), l'appel est devenu `new Disponibilite($db)` puis `$dispo->estLibre(...)`. | Dates vides, départ ≤ arrivée, capacité, 43 nuits, cumul des refus, bungalow déjà occupé | `2a2465c` |
| 2 | 13h26 | Claude (chat), Claude Sonnet 5.5 | Prix d'une nuit : saison × week-end, entiers uniquement, arrondi 0,5 vers le haut, liste des nuits avec leur prix (N2.2) | Gardée | Seul le chemin `require` de mon script de test a été corrigé (`/../vendor/autoload.php`). | `test_tarif.php` : 8 cas OK (180 000 le vendredi en haute saison, arrondis 4,5 → 5 et 3,6 → 4) | `35aca26` |
| 3 | 14h26 | Claude (chat), Claude Sonnet 5.5 | Annulation : paliers de pénalité, seuils doublés si la nuit d'arrivée est de haute saison, puis route `POST /annuler/@id` en suppression logique (N3.2, N3.3) | Modifiée | L'IA avait supposé une colonne `date_annulation` ; après lecture de `schema.sql`, remplacée par `annulee_le`. Aucun `DELETE`, seulement un `UPDATE`. | `test_annulation.php` ; bouton « Annuler » de la page : succès quand les conditions sont remplies | `eede111`, `2ff63cc` |

## Bilan personnel

*(Brouillon à reformuler avec vos propres mots.)*

1. L'IA ne voyait pas le code de mon binôme : elle a deviné une méthode statique et un nom de colonne, et les deux étaient faux. Il faut lui donner le vrai fichier avant de coder.
2. Pour les montants, aucun `float` : l'arrondi 0,5 vers le haut s'écrit `intdiv($x + moitié, diviseur)`.
3. Pour l'annulation, seule la nuit d'arrivée décide de la haute saison (R14), alors que pour le séjour minimal (R7) on teste toutes les nuits.
4. *À compléter avec ce que tu as appris par toi-même.*

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.