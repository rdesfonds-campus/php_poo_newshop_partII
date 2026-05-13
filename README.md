# Boutique PHP/POO — C7 à C12

Projet de démonstration couvrant les compétences C7 à C12 du module PHP/POO.

## Structure du projet

```
boutique/
├── public/
│   ├── index.php          ← Point d'entrée unique (Front Controller) — C11
│   └── .htaccess          ← Redirection Apache vers index.php
├── src/
│   ├── Database.php       ← Connexion PDO centralisée — C7
│   ├── Session.php        ← Gestion de la session/panier — C7
│   ├── Router.php         ← Routeur HTTP — C11
│   ├── Model/
│   │   ├── Category.php   ← Classe Category (encapsulation) — C8
│   │   ├── Product.php    ← Classe Product (getters/setters) — C8
│   │   └── Cart.php       ← Cart + CartItem (interaction objets) — C9
│   ├── Repository/
│   │   └── ProductRepository.php  ← Pattern Repository (CRUD) — C10
│   ├── Controller/
│   │   └── ProductController.php  ← Pattern MVC — C11
│   └── View/
│       ├── layout.php     ← Template commun
│       └── product/
│           ├── index.php  ← Vue liste
│           └── show.php   ← Vue détail
├── schema.sql             ← Script BDD MySQL — C7
├── phpstan.neon           ← Config PHPStan niveau 5 — C12
└── .php-cs-fixer.php      ← Config style PSR-12 — C12
```

## Installation

```bash
# 1. Cloner le dépôt
git clone https://github.com/rdesfonds-campus/boutique-php-poo.git
cd boutique-php-poo

# 2. Créer la base de données
mysql -u root -p < schema.sql

# 3. Installer les outils de qualité
composer require --dev friendsofphp/php-cs-fixer phpstan/phpstan

# 4. Lancer le serveur PHP intégré
php -S localhost:8000 -t public/
# → http://localhost:8000/products
```

## C12 — Commandes qualité

```bash
# Vérifier le style PSR-12 (sans modifier)
./vendor/bin/php-cs-fixer fix src/ --dry-run --diff

# Corriger automatiquement le style
./vendor/bin/php-cs-fixer fix src/

# Analyse statique niveau 5
./vendor/bin/phpstan analyse src/ --level=5

# Workflow Git recommandé
git add .
git commit -m "feat: add ProductRepository with CRUD methods"
git push origin main
```

## Compétences couvertes

| # | Compétence | Fichier(s) |
|---|-----------|-----------|
| C7 | Session + BDD PDO | `Database.php`, `Session.php`, `schema.sql` |
| C8 | Définir des classes | `Model/Category.php`, `Model/Product.php` |
| C9 | Faire interagir des objets | `Model/Cart.php` |
| C10 | Pattern Repository | `Repository/ProductRepository.php` |
| C11 | Pattern MVC | `Router.php`, `Controller/`, `View/` |
| C12 | Qualité de code | `phpstan.neon`, `.php-cs-fixer.php`, Git |
