# MR 515 - Symfony for Sale
___
### Développement Web Avancé

## Auteur(s)

* Nathan Gross
* Timoti Gomes Dos Santos

## Installation / Configuration

### Prérequis

* PHP 8.4 ou supérieur
* Composer
* Symfony CLI
* Docker et Docker Compose (PostgreSQL 16 et Adminer)
* Git

### Installation

1. Cloner le dépôt :

```bash
git clone https://github.com/timgmds/symfony-for-sale.git
cd symfony-for-sale
```

2. Installer les dépendances (installe aussi les hooks Git de GrumPHP) :

```bash
composer install
```

3. Lancer les conteneurs (PostgreSQL et Adminer) :

```bash
docker compose up -d
```

Le `DATABASE_URL` du fichier `.env` correspond déjà à la configuration Docker.
Créez un fichier `.env.local` uniquement si votre configuration diffère.

4. Créer la base de données et charger les données factices :

```bash
composer db
```

### Utilisateurs factices

Tous les utilisateurs factices ont le mot de passe `test`.

| Email                | Prénom | Nom     | Rôle           |
|----------------------|--------|---------|----------------|
| `admin@example.com`  | Admin  | Example | administrateur |
| `admin2@example.com` | Admin2 | Example | administrateur |
| `user@example.com`   | User   | Example | utilisateur    |
| `user2@example.com`  | User2  | Example | utilisateur    |

10 utilisateurs aléatoires sont également créés.

### Lancement du projet

```bash
composer start
```

L'application est accessible sur https://127.0.0.1:8000
(installez le certificat local avec `symfony server:ca:install` si le HTTPS ne fonctionne pas).

L'interface Adminer est accessible sur http://localhost:7080

### Scripts Composer

- `start` : lance le serveur web de test Symfony, sans limite de durée
- `db` : supprime et recrée la base de données, applique les migrations et charge les données factices
- `test:phpcs` : vérifie le style de code PHP avec PHP CS Fixer
- `fix:phpcs` : corrige le style de code PHP avec PHP CS Fixer
- `test:phpstan` : génère les classes Actor de Codeception puis vérifie le code PHP avec PHPStan
- `test:twigcs` : vérifie le style des fichiers Twig avec Twig CS Fixer
- `fix:twigcs` : corrige le style des fichiers Twig avec Twig CS Fixer
- `test:yaml` : vérifie les fichiers YAML du répertoire `config`
- `test:codeception` : recrée la base de données de test et lance les tests Codeception
- `test` : lance tous les scripts de vérification et Codeception
- `fix` : lance tous les scripts de correction de style

### Qualité de code

GrumPHP vérifie chaque commit :

- les messages doivent suivre les [Commits Conventionnels](https://www.conventionalcommits.org/fr/v1.0.0/),
  avec les types `build`, `ci`, `chore`, `docs`, `feat`, `fix`, `perf`, `refactor`, `revert`, `style` ou `test`
  (exemple : `feat(category): add category badge`) ;
- le code ne doit pas contenir `dump(`, `var_dump(`, `print_r(`, `die(`, `exit(` ou `exit;` ;
- PHP CS Fixer, PHPStan, Twig CS Fixer et le lint YAML doivent passer.
