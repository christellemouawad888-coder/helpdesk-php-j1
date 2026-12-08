La classe, c’est le modèle. Par exemple, Ticket décrit ce qu’un ticket contient. Le ticket de l’imprimante, lui, c’est un objet créé à partir de cette classe.
On peut créer plusieurs tickets avec la même classe. Chaque ticket garde son propre titre et sa propre priorité.
Le constructeur se lance quand on crée le ticket avec new. C’est à ce moment-là qu’on lui donne son titre, sa description et ses autres informations.
Les propriétés servent à garder les infos du ticket, comme son titre ou son état.
Le titre est une propriété parce que c’est une info. close() est une méthode parce qu’elle fait une action, fermer le ticket.
Avec private, on passe par les méthodes de la classe pour modifier les infos. Ça permet de vérifier les valeurs avant de les enregistrer.
Une méthode publique peut être utilisée depuis un autre fichier. Par exemple, dans le fichier de test, j’appelle getTitle() pour lire le titre.
On vérifie les valeurs pour éviter, par exemple, qu’un ticket ait un titre vide ou une priorité comme urgente++.
Une méthode d’instance s’utilise sur un objet, comme $ticket->close(). Une méthode statique s’appelle directement sur la classe, sans créer d’objet.
En mettant la classe Ticket dans son propre fichier, je peux l’utiliser dans index.php et dans le fichier de test en gardant un seul endroit où la modifier.