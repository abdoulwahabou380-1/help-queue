
## Question 1

The selected status is invalid.

Laravel refuse sleeping car cette valeur ne figure pas dans les statuts autorises par Ticket::STATUSES.

## Question 2

Le scope waiting() selectionne les tickets dont le statut
est waiting et les classe par identifiant croissant.
Le symbole ? represente le parametre waiting.


## Question 3

Il y a LK personnes devant moi.
Ce nombre correspond aux tickets en attente ayant un identifiant inferieur au mien.

## Question 4

Les badges affichent maintenant un objet JSON contenant les informations du sujet.

Cela est du au fait que $ticket->topic retourne un objet Topic et non une chaine de caracteres.

Pour afficher uniquement le nom, il faut utiliser $ticket->topic->name.

## Question 5

The selected topic id is invalid.

Cette erreur est produite par la regle exists:topics,id.
Elle verifie que le sujet selectionne existe dans la table topics.
La valeur 99 est refusee car elle ne correspond a aucun sujet.

## Question 6
Le sujet Git contient 3 tickets.
Ces tickets sont recuperes grace a la relation hasMany().

## Question 7

La liste JSON contient 8 elements.

L'objet topic contient les champs id, name, created_at et updated_at.

Un programme Python ou une application mobile pourrait exploiter ces donnees JSON.

# Questions de fin du TP3

## Question 1

Ticket::waiting() selectionne les tickets en attente et les classe par identifiant croissant.

Un scope permet de reutiliser une requete sans repeter le meme code.

## Question 2

La table tickets contient la colonne topic_id car chaque ticket appartient a un sujet.

Un sujet peut posseder plusieurs tickets : relation One-to-Many.

## Question 3

Une application mobile, un programme Python ou Postman peut exploiter les donnees JSON de /queue.json.
