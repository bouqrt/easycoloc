# easycoloc

Une application de [Bouchra El Qartit](https://github.com/bouqrt) pour répartir les dépenses d’un foyer, comprendre les soldes et confirmer les remboursements sans tableur.

![Budget mensuel](docs/screenshots/budget-1440.png)

## Essai sans inscription

Lancer `docker compose up --build demo`, ouvrir [la démo locale](http://localhost:8093) et choisir **Découvrir la démo**. Le foyer fictif Maison Jasmin comprend quatre membres et 21 dépenses sur trois mois. Les modifications sont bloquées côté serveur. L’adresse publique reste à vérifier.

[Vue mobile](docs/screenshots/budget-375.png) · [Historique](docs/screenshots/historique-1440.png) · [Ajout dans une base de test](docs/screenshots/ajout-1440.png)

## Fonctionnement

- Le propriétaire crée le foyer et partage manuellement un lien destiné à une adresse précise. Il expire après sept jours.
- Chaque dépense indique le payeur, la catégorie, la date et le montant en dirhams. Les parts sont enregistrées en centimes selon les membres présents à la saisie.
- Les totaux mensuels décrivent la consommation. Les soldes cumulent toutes les périodes.
- Le créancier confirme le paiement reçu hors application. easycoloc ne transfère aucun fonds.

Laravel 12, PHP 8.4+, Blade, CSS, Vite, Pest, SQLite ou PostgreSQL. Les contrôleurs filtrent les ressources par appartenance. Le service Ledger calcule les parts, les soldes et les suggestions.

```mermaid
erDiagram
 USERS ||--o{ COLOCATION_USER : participe
 COLOCATIONS ||--o{ COLOCATION_USER : contient
 COLOCATIONS ||--o{ INVITATIONS : genere
 COLOCATIONS ||--o{ EXPENSES : comptabilise
 CATEGORIES ||--o{ EXPENSES : classe
 EXPENSES ||--o{ EXPENSE_SHARES : repartit
 USERS ||--o{ EXPENSE_SHARES : doit
 COLOCATIONS ||--o{ REPAYMENTS : enregistre
```

## Installation avec écriture

Utiliser PHP 8.4 avec PDO SQLite, Composer 2 et Node 22. Dans un terminal POSIX préparer le projet.

```sh
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
```

Définir `DB_CONNECTION=sqlite`, retirer la ligne `DB_DATABASE` pour utiliser le fichier par défaut et conserver `EASY_DEMO=false`. Pour une base existante, sauvegarder les tables, contrôler les adhésions en double et vérifier les dates des anciennes dépenses avant la migration. Les parts historiques sont estimées à partir des adhésions disponibles à la date de saisie.

```sh
php artisan migrate
npm ci
npm run build
php vendor/bin/pest
composer audit
npm audit
php artisan serve
```

Créer un compte puis une colocation. Pour la démo autonome, utiliser une autre installation avec `EASY_DEMO=true`, `DB_CONNECTION=demo`, sessions et cache sur fichier, créer database/demo.sqlite, migrer puis lancer `php artisan db:seed --class=DemoSeeder`.

## Déploiement

Importer le Blueprint render.yaml de la branche de modernisation sur Render en vérifiant le plan gratuit. SQLite est recréée à chaque remplacement du conteneur. Le point de contrôle est /up.

Pour le profil persistant, fournir dans .env une clé stable, un mot de passe PostgreSQL unique, une URL HTTPS et les variables SMTP. Lancer `docker compose --profile persistent up --build app` puis placer le port local 8094 derrière un proxy HTTPS avec cookies sécurisés. Sauvegarder le volume PostgreSQL. Ne pas versionner les secrets.

## Limites

Le partage est égal. Une dépense antidatée utilise les membres actuels. Le foyer ne gère pas encore les départs, les quotes-parts personnalisées ni le rapprochement bancaire. Les suggestions soldent les comptes sans garantie de nombre minimal de virements.

[Préparation à l’entretien](docs/INTERVIEW_GUIDE.md)
