# Helpdesk

## Présentation

Helpdesk permet de signaler une panne informatique et de suivre le ticket. Ce projet a été réalisé dans le cadre du cours PHP orienté objet à IPSSI.

## Fonctionnalités

- Se connecter et se déconnecter.
- Créer un ticket avec un titre, une description et une priorité.
- Afficher la liste et ouvrir le détail d’un ticket.
- Modifier les informations et le statut d’un ticket ou le supprimer selon ses droits.

Un demandeur gère ses propres tickets. Un technicien peut aussi consulter les tickets encore actifs. Un administrateur peut gérer tous les tickets. Les tickets sont conservés en base.

## Technologies et prérequis

- PHP 8.4 avec PDO et le pilote `pdo_mysql`.
- MySQL ou MariaDB.
- Composer pour charger les classes et Git pour récupérer le dépôt.
- Bootstrap 5.3.3 chargé par CDN pour la présentation des pages.

Le dossier `src` contient les entités, les repositories, les services et les contrôleurs. Les points d’entrée sont dans `public` et le HTML dans `views`.

## Installation

```sh
git clone https://github.com/christellemouawad888-coder/helpdesk-php-j1.git
cd helpdesk-php-j1
composer dump-autoload
```

Démarrer MySQL, puis importer `database/schema.sql` depuis l’onglet **Importer** de phpMyAdmin si la base `helpdesk` est vide. Le script crée les tables `users` et `tickets` et relie chaque ticket à son auteur.

## Connexion à la base

`.env.example` montre les variables disponibles. PHP les lit dans l’environnement du terminal. Pour une installation locale, les valeurs par défaut sont `127.0.0.1`, le port `3306`, la base `helpdesk` et le compte `root` avec un mot de passe vide.

Si ta configuration est différente, définis `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` et `DB_PASSWORD` dans ton terminal selon tes réglages. Dans PowerShell, par exemple, `$env:DB_USER = "mon_compte_local"`. Garde le vrai mot de passe en local.

## Compte de démonstration et lancement

Dans PowerShell, à la racine du projet :

```powershell
$php = "php"
$env:HELPDESK_TEST_PASSWORD = Read-Host "Choisis un mot de passe de test"
& $php database/seed.php
& $php -d zend.assertions=1 tests/connexion-j4.php
& $php -d zend.assertions=1 tests/ticket-crud.php
Remove-Item Env:HELPDESK_TEST_PASSWORD
& $php -S localhost:8000 -t public
```

Si la commande `php` est introuvable, mets le chemin de ton `php.exe` Wamp dans la première ligne, par exemple `C:\wamp64\bin\php\php8.4.28\php.exe`.

Ouvre [le Helpdesk local](http://localhost:8000) et connecte-toi avec `camille@example.test` et le mot de passe choisi. Le script crée ce compte fictif et stocke uniquement son hash. Le serveur intégré sert aux essais locaux.

## Tests et recette

La [recette du Jour 5](docs/recette-j5.md) détaille les scénarios et les preuves. La [revue de sécurité](docs/revue-securite-j5.md) reprend les contrôles effectués et leurs limites. Les commandes ci-dessus permettent de rejouer les tests PHP.

## Limites connues

Le projet ne propose pas de formulaire d’inscription ni de procédure pour réinitialiser son mot de passe. L’affectation à un technicien existe dans le modèle des premiers jours. L’interface MySQL ne la gère pas. Les anciennes démos du Jour 3 utilisant le service en mémoire se lancent depuis la version `c15203d`.

## Auteur et contexte

Christelle Mouawad · IPSSI · Projet fil rouge PHP orienté objet.
