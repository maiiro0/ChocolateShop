# ChocolateShop

## Initialiser la base de données après avoir récupéré `main`

Ouvrir un terminal dans le dossier du projet. Il faut PHP 8.4.1 ou plus récent, l’extension PHP `pdo_mysql` et Composer.

```sh
composer install
```

## Tailwind CSS

En développement, laisser cette commande tourner dans un terminal pendant que le site est utilisé. Elle recompilera le CSS dès qu'une classe ou la feuille de style change.

```sh
composer tailwind:watch
```

Si `public/assets` a déjà été compilé et que le navigateur affiche encore un ancien style, ou pour publier les assets :

```sh
composer tailwind:refresh
```

En production, utiliser également `composer tailwind:refresh`. Éviter `asset-map:compile` seul en développement : le dossier compilé dans `public/assets` peut empêcher le serveur de développement de refléter les changements.

### Avec Docker

Démarrer Docker, puis lancer MariaDB. Docker crée la base `app` et le compte de développement correspondant aux valeurs de `.env`.

```sh
docker compose up -d --wait database
```

Symfony utilise la connexion de `.env` par défaut. Si `.env.local` contient déjà une ligne `DATABASE_URL` pour une autre base, retirer cette ligne pour utiliser la base Docker. Le port local 3306 doit être libre.

### Avec une installation locale de MySQL ou MariaDB, par exemple XAMPP

Démarrer le service MySQL ou MariaDB, puis créer un fichier `.env.local` à côté de `.env` avec une ligne de ce type.

```dotenv
DATABASE_URL="mysql://utilisateur:mot_de_passe@127.0.0.1:3306/chocolateshop?serverVersion=10.4.28-MariaDB&charset=utf8mb4"
```

Adapter le compte, le mot de passe, le port et `serverVersion` à l’installation locale. Si XAMPP utilise le compte `root` sans mot de passe, remplacer `utilisateur:mot_de_passe` par `root`. La commande `SELECT VERSION();` dans l’onglet SQL de phpMyAdmin permet de connaître la version du serveur. Pour MySQL, indiquer la version sans le suffixe `-MariaDB`. Git ignore `.env.local`, donc chacun peut y mettre ses propres identifiants.

Créer la base avec un compte qui en a le droit. Si la base a déjà été créée dans phpMyAdmin, passer directement aux migrations.

```sh
php bin/console doctrine:database:create --if-not-exists
```

### Créer les tables

Exécuter les migrations du projet, puis vérifier qu’elles sont toutes appliquées.

```sh
php bin/console doctrine:migrations:migrate
php bin/console doctrine:migrations:status
```

Le catalogue et l’accueil lisent les produits en base. Après les migrations, charger les 12 produits de `src/DataFixtures/AppFixtures.php` sur une base de développement dédiée aux données de démonstration. La commande efface les données déjà présentes dans cette base.

```sh
php bin/console doctrine:fixtures:load
```

Les tests du catalogue utilisent SQLite en mémoire via l’extension PHP `pdo_sqlite`.
