# Revue de sécurité du Jour 5

| Contrôle | Résultat |
|---|---|
| Données reçues dans les requêtes PDO | Les lectures et écritures qui utilisent une valeur reçue passent par des paramètres PDO. Un titre contenant une apostrophe a été enregistré et relu correctement |
| Affichage HTML | Les valeurs sont échappées par `htmlspecialchars()`. Les caractères `<b>` d’un titre sont restés visibles comme du texte |
| Validation côté serveur | Titre vide, description courte, priorité inconnue et statut inconnu ont été refusés. La longueur du titre est aussi vérifiée côté serveur |
| Erreur MySQL | Avec un nom de base invalide, la connexion affiche un message générique et renvoie HTTP 503. La réponse ne contient ni erreur PDO ni requête SQL |
| Configuration | `.env.example` ne contient pas de mot de passe. `.env` et `vendor/` sont ignorés par Git |
| Authentification | Le compte fictif est enregistré avec `password_hash()`. Le bon mot de passe a été accepté et un mauvais mot de passe a été refusé. L’identifiant de session est régénéré à la connexion |
| Accès privé | La page des tickets redirige sans session. Un autre demandeur ne peut ni ouvrir ni supprimer le ticket |
| Formulaires | Les écritures utilisent POST avec un jeton CSRF. L’absence du jeton et un jeton incorrect ont tous les deux donné une réponse 403 |

## Ce qui a changé

La connexion PDO et les repositories ont été rétablis. Le détail inaccessible reçoit maintenant un message contrôlé. La confirmation de suppression dépend du résultat du repository.

## Limites

Les parcours demandeur ont été testés sur une base locale fictive. Les droits des rôles technicien et administrateur ont été relus dans le code. Leurs parcours complets restent à rejouer. Les réglages de production comme HTTPS et la limitation des tentatives de connexion restent hors de cette démonstration locale.
