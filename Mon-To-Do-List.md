# To-do list : Personne B (TP Bungalows de Nosy Be)

28 tâches, plus P5 en commun avec A. Après P5, avancez sans attendre A en remplaçant sa partie par des valeurs écrites à la main. Notez le hash du commit à côté de chaque tâche terminée.

## Préparation

- [X] **P2** Cloner le dépôt, `composer install`, lancer `php -S localhost:8000 -t public`, vérifier que le dépôt s'ouvre en navigation privée. §1.3
- [X] **P4** Copier les modèles en `journal/journal-ETU<n°>.md` et `journal/journal-ia-ETU<n°>.md` (votre numéro). §1.5, §1.6
- [X] **P5** (avec A) Convenir des noms et signatures des méthodes (validation, disponibilité, saison, prix d'une nuit, annulation, réservation) et les noter dans `NOTES.md`. 30 min. §1.4

## Niveau 1 : disponibilité (R2)

- [X] **N1.5** Compléter à la main le tableau des chevauchements et répondre à la Question 1 dans `NOTES.md`. *Avant de coder.*
- [X] **N1.6** Classe de disponibilité : une seule requête SQL qui compte les conflits, paramètres liés, réservations `CONFIRMEE` seulement, fermetures traitées comme des réservations. R2. *Pas de boucle PHP.*
- [X] **N1.7** Ajouter un paramètre pour ignorer une réservation précise. §3 point 3
- [ ] **N1.8** Jeux d'essai de disponibilité (Ylang 14→16, 13→15, 12→16, 16→18 janvier ; Vanille 2→4 mars, 27 févr.→1er mars, 8→10 mars) et Question 2 dans `NOTES.md`. *Tester la classe directement.*
- [ ] **N1.10** Relire le code de A (niveau 1) et le noter dans votre journal.
- [ ] **N1.11** Poser l'étiquette `niveau-1` et la pousser (`git push --tags`).

## Niveau 2 : remises, taxe, acompte (R8 à R12)

- [ ] **N2.6** Remise de longue durée : 10 % dès 7 nuits, 15 % dès 14 nuits. R8. *Tester avec une liste de nuits écrite à la main.*
- [ ] **N2.7** Remise de fidélité : requête SQL des séjours terminés (courriel nettoyé, date du jour en paramètre), 5 % / 8 %, non applicable si une nuit est de haute saison. R9
- [ ] **N2.8** Choix de la remise la plus forte (égalité : longue durée) et arrondi à l'ariary. R10
- [ ] **N2.9** Taxe de séjour (2 000 Ar par adulte, 7 premières nuits) et acompte (30 % du net arrondi au millier supérieur, plafonné au net ; net entier si arrivée dans moins de 7 jours). R11, R12
- [ ] **N2.10** Vérifier les exemples B, C, D, D2, E, F et G. §4
- [ ] **N2.11** Répondre aux Questions 3 et 4 dans `NOTES.md`.
- [ ] **N2.13** Relire le code de A (niveau 2) et le noter dans votre journal.

## Niveau 3 : réservation sûre (R9, R15)

- [ ] **N3.6** Classe de réservation : `BEGIN IMMEDIATE`, vérification puis insertion, `COMMIT` ou `ROLLBACK` dans tous les cas (`try/finally`). R15
- [ ] **N3.7** Route `POST /reserver` : refaire contrôles et devis, enregistrer net, taxe et acompte (considéré comme versé). §5, §2.4
- [ ] **N3.8** `concurrence.php` : deux connexions SQLite, (a) double réservation sans verrou, (b) seconde demande refusée avec la méthode protégée. R15
- [ ] **N3.9** Question 7 dans `NOTES.md` : séquence d'événements d'une double réservation et rôle de `BEGIN IMMEDIATE`.
- [ ] **N3.10** Vérifier : même séjour réservé deux fois (second refusé) et séjours terminés (annulé ou futur ne comptent pas). R9, R15
- [ ] **N3.12** Relire le code de A (niveau 3) et le noter dans votre journal.

## Bonus B

- [ ] **B3** `bonus-declencheur.sql` : déclencheur refusant un chevauchement avec le message `CHEVAUCHEMENT`, démontré par deux `INSERT` directs.
- [ ] **B4** Question bonus dans `NOTES.md` : le déclencheur rend-il `BEGIN IMMEDIATE` inutile ?

## Livraison

- [ ] **L2** `NOTES.md` : 3 cas limites (au moins 5 au total avec ceux de A) et un bogue instructif.
- [ ] **L4** Captures d'écran de la page : un devis et une réservation.
- [ ] **L6** Essai complet du niveau 3 sur une base neuve, dont recréer la même réservation après une annulation.
- [ ] **L8** Finaliser votre journal de bord (hashes, relectures, étiquettes) et votre journal IA (déclaration, bilan personnel). *Chaque hash doit correspondre à un de vos commits visible en ligne.*
- [ ] **L10** Vérifier qu'aucun mot de passe ni base SQLite n'est publié, que `concurrence.php` et `NOTES.md` sont complets et que tout est poussé avant la clôture.
