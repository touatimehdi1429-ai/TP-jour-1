# Modélisation du projet Helpdesk

## Objet : Ticket

### Propriétés
- `id` : identifiant du ticket
- `title` : titre du ticket
- `description` : description du problème
- `priority` : priorité (`basse`, `normale`, `haute` ou `critique`)
- `status` : état (`ouvert`, `en_cours` ou `ferme`)

### Comportements
- `display()` : afficher les informations du ticket
- `changeTitle()` : modifier le titre après vérification
- `changePriority()` : modifier la priorité après vérification
- `close()` : fermer le ticket
- `getId()`, `getTitle()`, `getPriority()`, `getStatus()` : consulter certaines informations

## Objet : Utilisateur

### Propriétés
- `id` : identifiant de l'utilisateur
- `nom` : nom du collaborateur
- `prenom` : prénom du collaborateur
- `email` : adresse e-mail du collaborateur

### Comportements
- `display()` : afficher les informations de l'utilisateur
- `changeEmail()` : modifier l'adresse e-mail

## Séparation des responsabilités

Le ticket contient les informations liées à un incident informatique.
L'utilisateur contient les informations liées au collaborateur qui signale cet incident.
Les deux objets ne doivent donc pas mélanger leurs propriétés.
