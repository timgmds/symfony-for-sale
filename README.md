# Symfony for Sale

[![Vérifications](https://github.com/timgmds/symfony-for-sale/actions/workflows/verifications.yml/badge.svg)](https://github.com/timgmds/symfony-for-sale/actions/workflows/verifications.yml)

Site de petites annonces en **Symfony 7.4** et PHP 8.4, réalisé à deux par Nathan Gross et Timoti Gomes Dos Santos
pour le module de développement web avancé du BUT Informatique (IUT de Reims, 2026).

## Ce que fait l'application

- **Annonces** : création, modification, suppression, recherche, pagination, classement par catégorie.
- **Comptes** : inscription, confirmation de l'adresse par e-mail, connexion. Seul l'auteur d'une annonce peut la modifier ou la supprimer.
- **Favoris** : un cœur qui réagit sans recharger la page (Live Component).
- **Publication** : une annonce passe de brouillon à publiée, archivée ou close (composant Workflow).
- **Entretien** : `app:purge-registration` supprime les inscriptions jamais confirmées.

## Qui a fait quoi

| Nathan Gross | Timoti Gomes Dos Santos |
| --- | --- |
| Catégories et leurs données factices | Pagination et requêtes regroupées par jointure |
| Mise en place de Codeception, tests de la liste | Outils de qualité, intégration continue, tests du CRUD |
| Recherche dans les annonces | Comptes, connexion, droits de l'auteur (Voter) |
| Thème Bootstrap compilé en Sass | Inscription et confirmation par e-mail, purge des comptes |
| Circuit de publication (Workflow) | Favoris (Twig et Live Components) |

L'historique Git a été repris du GitLab de l'IUT ; seules les adresses e-mail en ont été retirées.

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

Les mêmes contrôles tournent à chaque envoi, sur GitHub Actions.

## Droits

Projet d'études de Nathan Gross et Timoti Gomes Dos Santos : le code est consultable, sans licence de réutilisation.
