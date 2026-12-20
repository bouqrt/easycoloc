# Défendre easycoloc en entretien

## Présentation en une minute

« J’ai travaillé sur easycoloc pour résoudre un problème que l’on rencontre en colocation. Quand une personne règle le loyer et une autre les courses, on perd vite le fil des remboursements. Mon projet Laravel gérait les foyers et les dépenses. La modernisation assistée a introduit un service de calcul qui mémorise chaque part en centimes. Cela évite de modifier les anciennes dettes à l’arrivée d’un colocataire. Le tableau de bord sépare les dépenses du mois et les soldes cumulés. L’application propose ensuite des remboursements. Seule la personne qui reçoit l’argent peut confirmer le règlement. J’ai des tests pour les arrondis, les accès entre foyers et les doubles confirmations. »

## Suivre une dépense

Le code de départ comportait les modèles utilisateur, colocation, invitation, catégorie et dépense. Les corrections de maintenance validaient l’appartenance du payeur. La modernisation a introduit les parts historiques, les règlements, l’acceptation des invitations, les graphiques, le mode démo et les tests métier.

La session Laravel identifie l’utilisateur. ExpenseController vérifie les données et retrouve le foyer parmi ses adhésions. Ledger enregistre la dépense et ses parts dans une transaction. DashboardController prépare les totaux et Blade les présente. Le volume PostgreSQL est destiné au mode persistant. La démonstration Docker utilise des données fictives sur SQLite.

## Quinze questions et réponses

1. **Pourquoi un service ?** Les calculs de répartition sont partagés entre le contrôleur, les tests et la démonstration.
2. **Que représente le pivot ?** Une adhésion entre un utilisateur et un foyer avec un rôle de propriétaire ou de membre.
3. **Pourquoi utiliser des centimes ?** Une addition entière évite les écarts d’arrondi entre les parts.
4. **Comment partager 10 DH à trois ?** Attribuer 334, 333 et 333 centimes par ordre stable des identifiants.
5. **Quel biais reste-t-il ?** Le premier identifiant absorbe plus souvent le centime restant. Une rotation serait possible.
6. **Pourquoi figer la répartition ?** L’arrivée d’un nouveau membre ne doit pas changer les dépenses déjà saisies.
7. **Comment calculer le solde ?** Avances moins parts dues plus remboursements versés moins remboursements reçus.
8. **Quel invariant tester ?** La somme des soldes vaut zéro.
9. **Comment proposer les paiements ?** Associer le plus grand débiteur au plus grand créancier et transférer le plus petit montant des deux positions absolues.
10. **Pourquoi la boucle se termine-t-elle ?** Chaque proposition annule au moins un solde non nul.
11. **Le nombre de virements est-il optimal ?** Aucune garantie. La stratégie gloutonne produit au maximum n moins un transferts.
12. **Comment éviter une invitation réutilisée ?** Vérifier le jeton haché, l’adresse, la date et le statut dans une transaction.
13. **Pourquoi verrouiller le foyer ?** Recalculer les soldes avant de confirmer le règlement limite les confirmations concurrentes.
14. **Quels tests montrer ?** LedgerTest pour les calculs, HouseholdTest pour les autorisations et DemoTest pour les restrictions.
15. **Que faut-il vérifier avant une migration ?** Les anciennes dates d’entrée, les doublons et les sauvegardes. Une adhésion supprimée ne peut pas être reconstituée sans historique.
