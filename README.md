## Jour 3 – Projet Helpdesk

Ce projet sert à créer des tickets quand il y a un problème informatique et à suivre leur état

Pour ce TP je me suis servie de PHP 8.4 avec Composer et Git

### Organisation du projet

Dans `src` il y a les classes du projet

Le repository garde les tickets en mémoire et le service vérifie ce qui est possible avec chaque ticket

Le contrôleur appelle le service quand on veut faire une action

Le scénario final est dans `public` et les vérifications sont dans `tests` et `examples`

### Lancer le projet

Une fois le dépôt récupéré je me place dans le dossier du projet et je lance

```sh
composer dump-autoload
php -d zend.assertions=1 public/index.php
```

On peut créer un ticket et le retrouver puis afficher la liste ou fermer un ticket

Le service permet aussi de supprimer un ticket

Les tickets restent dans un tableau et disparaissent quand on ferme le programme

### Vérifications

```sh
php -d zend.assertions=1 examples/demo_repository.php
php -d zend.assertions=1 tests/TicketServiceTest.php
php examples/demo_service.php
php -d zend.assertions=1 examples/demo_controller.php
```

### Bilan individuel

1. Une entité représente un objet du projet comme un ticket et le repository sert à enregistrer les tickets et à les retrouver
2. Le service applique les règles du projet et le repository gère les données
3. Le contrôleur reçoit la demande puis appelle le service et renvoie le résultat ou le message reçu en cas de problème
4. Avec une interface je peux changer le repository sans devoir réécrire le service
5. On donne le repository au service quand on crée le service donc on peut le remplacer plus facilement
6. Au début Windows bloquait PHP et même après avoir installé Composer le terminal ne le reconnaissait pas donc il a fallu recharger le PATH dans PowerShell
7. Pour la prochaine version je voudrais mettre les tickets dans une base de données pour pouvoir les retrouver après avoir fermé le programme