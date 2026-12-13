# Livraison du Jour 5

## Vérifications avant remise

- [x] Schéma importé sur une base fictive vide et deux tables présentes.
- [x] Connexion PDO et parcours essentiels vérifiés.
- [x] Capture de la connexion, de la liste et du détail sur écran étroit.
- [x] Recette, revue de sécurité et instructions de lancement dans le dépôt.
- [x] Configuration d’exemple sans mot de passe.
- [ ] Vérifier le commit et les documents sur GitHub après le push.

Dépôt prévu · [Helpdesk](https://github.com/christellemouawad888-coder/helpdesk-php-j1)

Branche · `main`

Pour relever le commit de la version livrée · `git rev-parse --short HEAD`

## Parcours de démonstration

Se connecter avec le compte fictif, créer un ticket de panne, puis l’ouvrir depuis la liste. Passer son statut à « En attente » et vérifier qu’il reste à cet état après rechargement. Ouvrir un identifiant inexistant pour montrer le message. Terminer par la déconnexion et vérifier que la liste redirige vers la connexion.

## Bilan

1. Le test de connexion PDO m’a permis de repérer le problème de démarrage le plus important.
2. Il manquait la classe de connexion dans le dépôt. Les repositories qui dépendent de cette classe ne pouvaient pas travailler avec la base.
3. Le navigateur aide à remplir le formulaire. Le serveur vérifie les valeurs reçues avant de les utiliser.
4. Une requête préparée sépare le SQL des valeurs. Le service doit encore contrôler que ces valeurs respectent les règles du projet.
5. Les données doivent être échappées quand on les affiche pour que le navigateur les présente comme du texte.
6. Le README doit donner les prérequis, la création de la base, la configuration, les commandes de lancement et le compte de test.
7. Les parcours demandeur sont vérifiés. Les parcours complets des autres rôles restent à tester et l’affectation n’est pas disponible dans l’interface MySQL.
8. Pour la suite je commencerais par ajouter une vraie affectation de ticket à un technicien et la vérifier avec deux comptes.

## Références

TP Jour 5, p. 4 à 11 et p. 18. Cours Jour 5, diapo 15 pour Bootstrap 5 et diapos 39–40 pour la recette.
