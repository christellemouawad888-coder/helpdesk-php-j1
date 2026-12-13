# Recette du Jour 5

La recette a été faite avec PHP 8.4.27, MariaDB 11.8 et Chromium sur une base de test vide, créée avec `database/schema.sql`. Le compte et les tickets sont fictifs. Le ticket créé pendant cette recette porte le numéro 2.

| ID | Scénario et résultat attendu | Résultat observé | Statut |
|---|---|---|---|
| REC-01 | Ouvrir le Helpdesk. La page de connexion doit s’afficher | La page redirige vers le formulaire sans erreur. [Capture](captures-j5/connexion.png) | PASS |
| REC-02 | Se connecter et consulter la liste | Le formulaire fonctionne au clavier. La liste vide s’affiche après connexion puis le ticket apparaît après sa création. [Capture](captures-j5/liste.png) | PASS |
| REC-03 | Créer un ticket avec une description et une priorité valides | Le ticket n° 2 a été confirmé à l’écran et retrouvé en base. [Capture](captures-j5/liste.png) | PASS |
| REC-04 | Essayer un titre vide ou une priorité inconnue | Le serveur a renvoyé une erreur 422 dans les deux cas. Seul le ticket valide figurait en base à la fin de la recette | PASS |
| REC-05 | Ouvrir le ticket depuis la liste | Le titre et la description du ticket n° 2 sont affichés. [Capture](captures-j5/detail-mobile.png) | PASS |
| REC-06 | Demander le détail du ticket n° 999999 | Réponse 404 avec le message « Ticket introuvable ou accès refusé » | PASS |
| REC-07 | Passer le ticket n° 2 à « En attente » | Le badge a changé. La base contenait `waiting` après rechargement. [Capture](captures-j5/detail-mobile.png) | PASS |
| REC-08 | Ouvrir la page privée sans session et après déconnexion | Redirection vers la connexion. Un autre demandeur ne pouvait ni consulter ni supprimer le ticket n° 2 | PASS |

Les scripts PHP de connexion PDO, de CRUD et d’authentification ont aussi terminé sans erreur. La vue du détail a été vérifiée à 390 px sans défilement horizontal.

## Anomalies traitées

| Problème | Comment le retrouver | Couche et correction | Vérification |
|---|---|---|---|
| La version précédente ne démarrait pas côté MySQL | Dans le commit `c25b779`, générer l’autoloader et lancer `tests/connexion-j4.php`. PHP indique que `App\Database\Database` est introuvable | La classe PDO et les deux repositories n’étaient pas publiés. Ils ont été ajoutés | La connexion PDO et le CRUD ont réussi sur la base vide |
| Le modèle en mémoire ne correspondait pas au schéma SQL | L’ancienne entité ne propose pas `getDescription()` ni `getUserId()` et attend des statuts en français | L’entité expose les champs nécessaires et accepte les valeurs du schéma. Les démos du modèle objet gardent leurs valeurs françaises | Création et modification de statut réussies avec les valeurs MySQL |
| Une suppression pouvait rediriger comme une réussite lorsqu’aucune ligne n’était supprimée | Dans l’ancien point d’entrée, le résultat de `delete()` était ignoré | Le point d’entrée tient compte du résultat avant d’afficher la confirmation | Suppression réussie dans le test CRUD. Refus vérifié avec un autre compte |
