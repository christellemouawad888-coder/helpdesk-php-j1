# Projet Helpdesk

## Description

Helpdesk est un programme pour gérer des tickets informatiques comme un ordinateur qui ne démarre plus ou un problème de Wi-Fi

## Version de PHP

J’ai utilisé PHP 8.4.28 avec WampServer

## Pour lancer les scripts

- php index.php lance la démonstration du Jour 1.
- php examples/demo_relations.php lance la démo des relations.
- php examples/demo_inheritance.php lance la démo de l’héritage.
- php examples/demo_polymorphism.php
lance la démo des notifications.

## Ce que j’ai fait au Jour 2

J ai relié chaque ticket à son créateur. On peut aussi affecter un technicien à un ticket et ajouter plusieurs commentaires. J ai créé les classes Client et Technician et ajouté les notifications pour les tickets et les commentaires.

## Tests disponibles

- php tests/test-ticket.php vérifie les modifications du ticket et le refus des valeurs invalides.
- php -d zend.assertions=1 tests/TicketTest.php vérifie le créateur, le technicien et les commentaires.
- php -d zend.assertions=1 tests/UserTest.php` vérifie les rôles et les méthodes héritées.
- php -d zend.assertions=1 tests/NotificationTest.php vérifie les notifications du ticket et du commentaire.

## Difficultés rencontrées
Au début  PowerShell ne reconnaissait pas la commande php. J ai utilisé le chemin complet de PHP dans WampServer. J avais aussi mis demo_relations.php au mauvais endroit donc j ai bloquer et jai demander à chat une solution il m as conseiller de  le déplacer dans le dossier examples.
Je sais pas pourquoi mais j ai eu du mal à savoir quels fichiers modifier quand j ai ajouté le créateur au ticket. Je suis revenue au cours presque à chaque étape. Les exemples étaient précis et m ont beaucoup aidée à comprendre quoi écrire et où le mettre vraiment le cours etait une très bonne source

## Choix de conception
J ai gardé les classes dans src pour continuer avec la structure du Jour 1. Client et Technician sont au près  de User parce qu ils ont des informations en commun. Ticket et Comment utilisent la même interface pour les notifications.