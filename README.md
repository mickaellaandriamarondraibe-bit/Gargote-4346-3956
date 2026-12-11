# Gargote-4346-3956

Application web Gargote construite avec FlightPHP et SQLite.

## Prérequis

- PHP 8.1 ou plus récent avec les extensions `pdo` et `pdo_sqlite` activées.
- Les dépendances Composer sont déjà présentes dans `src/vendor/`. Si elles doivent être réinstallées, exécuter `composer install` depuis `src/`.

## Lancer l'application

Depuis la racine du dépôt :

```sh
cd src
php -S 127.0.0.1:8000 -t public public/router.php
```

Ouvrir ensuite [http://127.0.0.1:8000](http://127.0.0.1:8000). Le serveur reste actif dans le terminal ; utiliser `Ctrl+C` pour l'arrêter.

Le serveur PHP intégré convient au développement local. Pour modifier le port, remplacer `8000` dans la commande et dans l'adresse du navigateur.
