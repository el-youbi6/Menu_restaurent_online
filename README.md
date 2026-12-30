# Menu de Restaurant

Application Laravel/MySQL pour le site du restaurant. Les pages publiques conservent leur présentation et leurs feuilles de style d’origine; les plats et catégories sont chargés depuis MySQL.

## Prérequis

- PHP 8.3+ avec `pdo_mysql`
- Composer
- MySQL en cours d’exécution

## Installation

1. Créez une base MySQL nommée `restaurant_menu`.
2. Si `.env` n’existe pas, copiez `.env.example` vers `.env`. Renseignez ensuite les paramètres MySQL dans `.env` sans partager ce fichier.
3. Depuis ce dossier, exécutez :

   ```sh
   composer install --no-dev
   php artisan migrate --seed
   php artisan storage:link
   php artisan admin:create
   php artisan serve
   ```

Si `APP_KEY` est vide dans un nouvel environnement, exécutez `php artisan key:generate` avant la migration. Ne régénérez pas une clé déjà utilisée.

Ouvrez l’adresse indiquée par `php artisan serve` et connectez-vous sur `/admin/login` avec le compte créé par `admin:create`. Le mot de passe demandé par la commande doit faire au moins 12 caractères.

## Fonctionnalités

- Administration protégée, limitation des tentatives de connexion, comptes `admin` et `staff`. Les administrateurs gèrent les plats, catégories et comptes; l’équipe gère les commandes et messages.
- Ajout, modification et suppression des plats et catégories. Les images téléversées sont limitées aux formats JPG, PNG, WebP et AVIF (5 Mo maximum).
- Messages de contact enregistrés dans MySQL et consultables dans l’administration.
- Panier en session et commandes enregistrées avec un instantané des noms/prix. Paiement en espèces à la livraison ou au retrait; aucun paiement en ligne n’est configuré.
- Catégories initiales : `food`, `fast-food`, `juice`. Les nouvelles catégories reçoivent un slug généré depuis leur nom.

Routes publiques : `/`, `/contact`, `/menu/{catégorie}`, `/cart`, `/checkout`. Administration : `/admin/login`.
