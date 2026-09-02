# MR 515 - Symfony for Sale
___
### Développement Web Avancé

## Auteur

* Nathan Gross

## Installation / Configuration

### Prérequis

* PHP 8.2 ou supérieur
* Composer
* Symfony CLI (optionnel mais recommandé)
* Un serveur de base de données compatible (MySQL ou MariaDB)
* Git
___
### Installation

1. Cloner le dépôt Git :

```bash
git clone <url-du-depot>
cd symfony-for-sale
```

2. Installer les dépendances PHP :

```bash
composer install
```

3. Configurer la connexion à la base de données dans le fichier `.env.local` :

```env
DATABASE_URL="mysql://utilisateur:motdepasse@127.0.0.1:3306/nom_base"
```

4. Créer la base de données et exécuter les migrations :

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

5. Charger les données de démonstration (si des fixtures sont présentes) :

```bash
php bin/console doctrine:fixtures:load
```
___
### Lancement du projet

Démarrer le serveur Symfony :

```bash
symfony server:start
```

Ou avec PHP :

```bash
php -S localhost:8000 -t public
```

L'application sera accessible à l'adresse :

```
http://localhost:8000
```
---
