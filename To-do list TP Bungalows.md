# To-do list : TP Flight PHP, Bungalows de Nosy Be

Répartition : **28 tâches pour A, 28 pour B**, 1 tâche commune (P5). Après P5, chacun avance sans attendre l'autre en remplaçant la partie de l'autre par des valeurs écrites à la main. Notez le hash du commit à côté de chaque tâche terminée.

## Préparation

- [ ] **P1** (A) Créer le dépôt public vide (sans fichier d'initialisation), inviter B avec droit d'écriture, premier commit « Projet de départ » puis push. §1.3
- [ ] **P2** (B) Cloner le dépôt, `composer install`, lancer `php -S localhost:8000 -t public`, vérifier que le dépôt s'ouvre en navigation privée. §1.3
- [ ] **P3** (A) Copier les modèles en `journal/journal-ETU<n°>.md` et `journal/journal-ia-ETU<n°>.md` (son propre numéro). §1.5, §1.6
- [ ] **P4** (B) Copier les modèles en `journal/journal-ETU<n°>.md` et `journal/journal-ia-ETU<n°>.md` (son propre numéro). §1.5, §1.6
- [ ] **P5** (A + B) Convenir des noms et signatures des méthodes (validation, disponibilité, saison, prix d'une nuit, annulation, réservation) et les noter dans `NOTES.md`. Seule tâche commune, 30 min. §1.4

## Niveau 1 : disponibilité et validation

**Personne A : validation (R1, R3, R4)**

- [X] **N1.1** (A) Contrôle des dates : format `AAAA-MM-JJ` strict, vraie date, arrivée pas dans le passé (le jour même permis), départ strictement après l'arrivée. R1. *Date du jour passée en paramètre.*
- [X] **N1.2** (A) Contrôle de capacité (adultes + enfants/2 arrondi au supérieur) et de durée (≤ 30 nuits, au moins 1 adulte). Refus cumulables. R3, R4, §2.4. *Si une date est invalide, seul ce refus s'affiche.*
- [X] **N1.3** (A) Route `POST /devis` (niveau 1) : enchaîner les contrôles, afficher la liste des refus ou « demande acceptable », refuser un numéro de bungalow inexistant. §3, §2.4. *Appelle la disponibilité de B selon la signature de P5.*
- [X] **N1.4** (A) Jeux d'essai de validation (capacité, adulte, 30 février via `curl`, départ = arrivée, plus de 30 nuits, arrivée passée), date simulée 2026-12-18. §3
- [X] **N1.9** (A) Relire le code de B (niveau 1) et le noter dans son journal.

**Personne B : disponibilité (R2)**

- [X] **N1.5** (B) Compléter à la main le tableau des chevauchements et répondre à la Question 1 dans `NOTES.md`. *Avant de coder.*
- [X] **N1.6** (B) Classe de disponibilité : une seule requête SQL qui compte les conflits, paramètres liés, réservations `CONFIRMEE` seulement, fermetures traitées comme des réservations. R2. *Pas de boucle PHP.*
- [X] **N1.7** (B) Ajouter un paramètre pour ignorer une réservation précise. §3 point 3
- [X] **N1.8** (B) Jeux d'essai de disponibilité (Ylang 14→16, 13→15, 12→16, 16→18 janvier ; Vanille 2→4 mars, 27 févr.→1er mars, 8→10 mars) et Question 2 dans `NOTES.md`. *Tester la classe directement.*
- [X] **N1.10** (B) Relire le code de A (niveau 1) et le noter dans son journal.
- [X] **N1.11** (B) Poser l'étiquette `niveau-1` et la pousser (`git push --tags`).

## Niveau 2 : tarification

**Personne A : saisons, week-end, séjour minimal (R5 à R7)**

- [X] **N2.1** (A) Classe de saison : coefficient 150 / 120 / 100 selon la date de la nuit, bornes incluses. R5
- [X] **N2.2** (A) Prix d'une nuit (saison × majoration vendredi/samedi, entiers, arrondi 0,5 vers le haut) et liste des nuits avec leur prix. R6. *B utilise cette liste : respecter la signature de P5.*
- [X] **N2.3** (A) Séjour minimal : 5 nuits si une nuit du 24 déc. au 1er janv., sinon 3 si haute saison, sinon 1. R7
- [X] **N2.4** (A) Compléter `POST /devis` : séjour minimal puis devis complet (nuits, sous-total, remise, net, taxe, total, acompte, détail nuit par nuit). §4. *Intégrer les calculs de B quand leur méthode est prête.*
- [X] **N2.5** (A) Vérifier prix des nuits (180 000 / 216 000 / 324 000), séjour minimal (3 cas) et exemples A et H. §4
- [X] **N2.12** (A) Relire le code de B (niveau 2) et le noter dans son journal.
- [X] **N2.14** (A) Poser l'étiquette `niveau-2` et la pousser.

**Personne B : remises, taxe, acompte (R8 à R12)**

- [X] **N2.6** (B) Remise de longue durée : 10 % dès 7 nuits, 15 % dès 14 nuits. R8. *Tester avec une liste de nuits écrite à la main.*
- [X] **N2.7** (B) Remise de fidélité : requête SQL des séjours terminés (courriel nettoyé, date du jour en paramètre), 5 % / 8 %, non applicable si une nuit est de haute saison. R9
- [X] **N2.8** (B) Choix de la remise la plus forte (égalité : longue durée) et arrondi à l'ariary. R10
- [X] **N2.9** (B) Taxe de séjour (2 000 Ar par adulte, 7 premières nuits) et acompte (30 % du net arrondi au millier supérieur, plafonné au net ; net entier si arrivée dans moins de 7 jours). R11, R12
- [X] **N2.10** (B) Vérifier les exemples B, C, D, D2, E, F et G. §4
- [X] **N2.11** (B) Répondre aux Questions 3 et 4 dans `NOTES.md`.
- [X] **N2.13** (B) Relire le code de A (niveau 2) et le noter dans son journal.

## Niveau 3 : annulation et réservation sûre

**Personne A : annulation (R13, R14)**

- [X] **N3.1** (A) Table de décision de l'annulation dans `NOTES.md` (une ligne par palier, deux saisons). *Avant de coder.*
- [X] **N3.2** (A) Classe d'annulation : pénalité par palier, seuils doublés si la nuit d'arrivée est de haute saison, remboursement et reste dû. R13, R14
- [X] **N3.3** (A) Route `POST /annuler/@id` : refus (inconnue, déjà annulée, date ≥ départ), statut `ANNULEE`, pénalité, remboursement et date d'annulation enregistrés. §2.4. *Suppression logique, jamais de `DELETE`.*
- [X] **N3.4** (A) Jeux d'essai : 3 essais Rakoto et 4 essais de haute saison, base neuve à chaque essai. §5
- [X] **N3.5** (A) Répondre aux Questions 5 et 6 dans `NOTES.md`.
- [X] **N3.11** (A) Relire le code de B (niveau 3) et le noter dans son journal.
- [X] **N3.13** (A) Poser l'étiquette `niveau-3` et la pousser.

**Personne B : réservation sûre (R9, R15)**

- [X] **N3.6** (B) Classe de réservation : `BEGIN IMMEDIATE`, vérification puis insertion, `COMMIT` ou `ROLLBACK` dans tous les cas (`try/finally`). R15
- [X] **N3.7** (B) Route `POST /reserver` : refaire contrôles et devis, enregistrer net, taxe et acompte (considéré comme versé). §5, §2.4
- [X] **N3.8** (B) `concurrence.php` : deux connexions SQLite, (a) double réservation sans verrou, (b) seconde demande refusée avec la méthode protégée. R15
- [X] **N3.9** (B) Question 7 dans `NOTES.md` : séquence d'événements d'une double réservation et rôle de `BEGIN IMMEDIATE`.
- [X] **N3.10** (B) Vérifier : même séjour réservé deux fois (second refusé) et séjours terminés (annulé ou futur ne comptent pas). R9, R15
- [X] **N3.12** (B) Relire le code de A (niveau 3) et le noter dans son journal.

## Bonus

- [ ] **B1** (A) Bonus A : algorithme de la prochaine arrivée libre (bungalow, nombre de nuits, date de début, horizon d'un an, sinon « aucune »).
- [ ] **B2** (A) Bonus A : afficher le résultat dans la page et le vérifier.
- [ ] **B3** (B) Bonus B : `bonus-declencheur.sql`, déclencheur refusant un chevauchement avec le message `CHEVAUCHEMENT`, démontré par deux `INSERT` directs.
- [ ] **B4** (B) Question bonus dans `NOTES.md` : le déclencheur rend-il `BEGIN IMMEDIATE` inutile ?

## Livraison

- [X] **L1** (A) `NOTES.md` : répartition du travail, architecture, et 2 cas limites (exigence, cas, décision, comment vérifié).
- [X] **L2** (B) `NOTES.md` : 3 cas limites (au moins 5 au total avec L1) et un bogue instructif.
- [X] **L3** (A) Captures d'écran de la page : un refus et une annulation.
- [X] **L4** (B) Captures d'écran de la page : un devis et une réservation.
- [X] **L5** (A) Essai complet des niveaux 1 et 2 sur une base neuve (supprimer `data/bungalows.sqlite`).
- [X] **L6** (B) Essai complet du niveau 3 sur une base neuve, dont recréer la même réservation après une annulation.
- [X] **L7** (A) Finaliser son journal de bord (hashes, relectures, étiquettes) et son journal IA (déclaration, bilan personnel). *Chaque hash doit correspondre à un commit de son auteur visible en ligne.*
- [X] **L8** (B) Finaliser son journal de bord (hashes, relectures, étiquettes) et son journal IA (déclaration, bilan personnel).
- [X] **L9** (A) Vérifier le dépôt en navigation privée : étiquettes `niveau-1/2/3` poussées, journaux des deux personnes visibles.
- [ ] **L10** (B) Vérifier qu'aucun mot de passe ni base SQLite n'est publié, que `concurrence.php` et `NOTES.md` sont complets et que tout est poussé avant la clôture.
