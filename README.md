# Projet Helpdesk – Jour 1

## Présentation
Première version d'une application interne de gestion des incidents informatiques.
Ce projet constitue le socle métier du Helpdesk avec PHP orienté objet.

## Prérequis
- PHP 8.4 (ou version compatible)
- Git
- Un terminal et un éditeur de code

## Structure
- `src/Ticket.php` : classe métier Ticket
- `tests/test-ticket.php` : tests de création, modification et validation
- `docs/modelisation.md` : modélisation des objets Ticket et Utilisateur
- `index.php` : scénario de démonstration avec trois tickets
- `docs/bilan-j1.md` : réponses aux questions de recul

## Exécution
Depuis la racine du projet :

```bash
php -v
php tests/test-ticket.php
php index.php
```

## Fonctionnalités
- Création de tickets avec propriétés typées
- Encapsulation des données avec `private`
- Consultation avec des getters
- Affichage des informations
- Modification du titre et de la priorité
- Fermeture d'un ticket
- Validation des priorités, titres et états
- Démonstration avec trois tickets

## Difficultés rencontrées
À compléter selon les difficultés réellement rencontrées pendant la réalisation.
