## Jour 4 – Helpdesk avec MySQL

Dans ce TP les tickets sont enregistrés dans MySQL. Je peux donc les retrouver même après avoir fermé le programme

Pour lancer le projet il faut PHP 8.4 avec PDO et pdo_mysql ainsi que Composer et MySQL ou MariaDB

### Préparer la base

Dans phpMyAdmin je commence par importer `database/schema.sql`. Ce fichier crée la base `helpdesk` avec les deux tables `users` et `tickets`

Chaque utilisateur et chaque ticket a son propre `id`. Le champ `user_id` permet de savoir qui a créé le ticket. Deux comptes ne peuvent pas avoir le même e-mail et le mot de passe est gardé sous forme de hash

Le fichier `.env.example` montre les réglages de connexion. Si les identifiants sont différents sur un autre PC on peut les renseigner dans PowerShell avec `$env:DB_USER` et `$env:DB_PASSWORD`

### Lancer sur mon PC

Je démarre WampServer puis je lance ces commandes dans le terminal de VS Code

```powershell
$php = "C:\wamp64\bin\php\php8.4.28\php.exe"
& $php -d zend.assertions=1 tests/connexion-j4.php
$env:HELPDESK_TEST_PASSWORD = Read-Host "Choisis un mot de passe de test"
& $php database/seed.php
& $php -d zend.assertions=1 tests/ticket-crud.php
Remove-Item Env:HELPDESK_TEST_PASSWORD
& $php -S localhost:8000 -t public
```

Ensuite je vais sur http://localhost:8000 et je me connecte avec `camille@example.test` et le mot de passe choisi dans le terminal

Une fois connectée je peux créer un ticket puis le retrouver dans la liste. Je peux aussi le modifier ou le supprimer si mon compte en a le droit

### Mes vérifications

Les deux tables sont bien visibles dans phpMyAdmin et le test de connexion à MySQL a réussi

Il me reste à confirmer le résultat de `tests/ticket-crud.php`. Ce script vérifie les identifiants de connexion et les différentes actions sur un ticket

Dans le navigateur il me reste à vérifier que la page est bloquée sans connexion et après la déconnexion. Je dois aussi vérifier que le formulaire est refusé si le jeton CSRF manque ou est incorrect et que les balises dans un titre restent affichées comme du texte. Avec deux comptes je peux vérifier que chaque demandeur voit seulement ses propres tickets

Pour créer le compte de test je passe par le script `database/seed.php`