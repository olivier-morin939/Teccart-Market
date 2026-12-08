# Teccart Market

Teccart Market est une place de marché étudiante réalisée avec Laravel. Les étudiants peuvent publier des annonces, discuter avec les vendeurs, proposer un prix et simuler un achat. Un compte administrateur donne accès aux tableaux de gestion.

## 1. Prérequis

- PHP 8.3 ou plus récent, avec `pdo_sqlite` pour SQLite ou `pdo_mysql` pour MySQL.
- Composer 2.
- Node.js 20.19 ou une version 22.12 ou ultérieure compatible avec Vite, avec npm.

Exécutez les commandes depuis le dossier du projet, là où se trouve le fichier `artisan`.

## 2. Installer les dépendances

```sh
composer install
npm install
```

## 3. Configurer Laravel et la base de données

Configurer le fichier `.env` avec vos informations de base de donnees.


### MySQL avec Laragon

Démarrez MySQL et créez une base vide nommée `teccart_market`. Adaptez le port et les identifiants à votre serveur. Le port courant est `3306`. Si votre installation utilise `3309`, indiquez `3309`.

```dotenv
APP_ENV=local
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=teccart_market
DB_USERNAME=root
DB_PASSWORD=
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

Les réglages de session, de cache et de file d’attente ci-dessus permettent de démarrer avec les tables fournies dans le projet.

## 4. Appliquer les migrations et charger les données de test

Exécutez ces commandes dans l’ordre.

```sh
php artisan config:clear
php artisan migrate
php artisan db:seed
php artisan storage:link
```

- `migrate` crée les tables.
- `db:seed` ajoute deux étudiants, un administrateur et six annonces de démonstration. Réexécuter le seeder conserve les comptes existants.
- `storage:link` rend accessibles les images et les icônes stockées dans `storage/app/public`. Si le lien `public/storage` existe déjà et pointe vers ce dossier, passez à l’étape suivante.

## 5. Lancer le serveur

### Démarrage avec le CSS compilé

```sh
npm run build
php artisan serve
```

Ouvrez [Teccart Market en local](http://127.0.0.1:8000). Le terminal doit rester ouvert pendant l’utilisation du site. Arrêtez le serveur avec `Ctrl+C`.

### Développement avec rechargement des ressources

Ouvrez deux terminaux à la racine du projet. Dans le premier, lancez Laravel. Dans le second, lancez Vite.

```sh
php artisan serve
```

```sh
npm run dev
```

Utilisez l’adresse Laravel affichée par `php artisan serve` pour accéder au site.

## 6. Comptes de test

Après le seeder, connectez-vous avec l’un des comptes ci-dessous. Le mot de passe de démonstration est `TeccartDemo2026!` pour les trois comptes sur une base neuve.

| Compte | Rôle | Adresse courriel |
| --- | --- | --- |
| Camille Roy | Étudiant | `camille@teccart.example` |
| Malik Tremblay | Étudiant | `malik@teccart.example` |
| Alex Admin | Administrateur | `admin@teccart.example` |

Pour tester un achat, ouvrez une annonce avec le compte de l’autre étudiant, envoyez une offre, puis ouvrez une nouvelle session avec le compte du vendeur pour l’accepter. Revenez au compte de l’acheteur et ouvrez **Mes commandes**. Le panneau d’administration est accessible depuis **Mon compte** avec le compte admin.
