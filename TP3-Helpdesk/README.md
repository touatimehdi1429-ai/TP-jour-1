# Projet Helpdesk – TP Jour 3

## Objectif

Mettre en place une architecture PHP en couches afin de créer, consulter, fermer et supprimer des tickets sans mélanger les responsabilités du modèle métier, de l'accès aux données, des règles métier et du contrôleur.

Cette version réalise la **partie obligatoire** du TP3. Le repository utilise un tableau PHP en mémoire : aucune base de données n'est nécessaire.

## Prérequis

- PHP 8.0 ou supérieur (PHP 8.4 est la version attendue dans le TP)
- Un terminal et un éditeur de code

## Architecture

```text
TP3-Helpdesk/
├── src/
│   ├── Entities/
│   │   ├── User.php
│   │   ├── Client.php
│   │   ├── Technician.php
│   │   ├── Ticket.php
│   │   └── Comment.php
│   ├── Repositories/
│   │   ├── TicketRepositoryInterface.php
│   │   └── InMemoryTicketRepository.php
│   ├── Services/
│   │   └── TicketService.php
│   ├── Controllers/
│   │   └── TicketController.php
│   ├── Exceptions/
│   │   └── .gitkeep
│   └── bootstrap.php
├── public/
│   └── index.php
├── tests/
│   ├── RepositoryTest.php
│   ├── TicketServiceTest.php
│   ├── ControllerTest.php
│   ├── bootstrap.php
│   └── run.php
└── docs/
    └── bilan-jour-3.md
```

## Organisation des responsabilités

- **Entities** : représentent les objets métier (`Ticket`, `User`, `Client`, `Technician`, `Comment`).
- **Repositories** : fournissent les opérations d'accès aux tickets. `InMemoryTicketRepository` les conserve dans un tableau.
- **Services** : appliquent les règles métier. `TicketService` crée, consulte, ferme et supprime les tickets.
- **Controllers** : coordonnent les actions et délèguent les traitements au service.
- **Exceptions** : dossier réservé aux exceptions spécifiques des parties complémentaires. Le socle obligatoire utilise les exceptions PHP standard.

Le service dépend de `TicketRepositoryInterface`, pas directement de `InMemoryTicketRepository`. Le contrôleur dépend de `TicketService` et ne manipule pas le repository.

## Installation et lancement

Aucune installation de dépendance n'est nécessaire. Un autoloader PSR-4 minimal est fourni dans `src/bootstrap.php`.

Depuis la racine du dossier `TP3-Helpdesk`, lancer le scénario complet :

```bash
php public/index.php
```

Le scénario crée un demandeur et deux tickets, affiche la liste, consulte le premier ticket, ferme celui-ci, affiche à nouveau la liste et vérifie que la deuxième fermeture est refusée.

### Sous Windows avec XAMPP

Si la commande `php` n'est pas reconnue dans PowerShell :

```powershell
& "C:\xampp\php\php.exe" public/index.php
```

## Tests

Lancer les tests fonctionnels :

```bash
php tests/run.php
```

Avec XAMPP sous Windows :

```powershell
& "C:\xampp\php\php.exe" tests/run.php
```

Les tests vérifient le repository (enregistrement, recherche, liste, suppression), les règles du service (validation, fermeture simple, double fermeture, ticket absent) et les actions du contrôleur.

## Limites connues

- Les tickets sont stockés uniquement en mémoire : ils disparaissent à la fin de l'exécution.
- Aucune connexion MySQL/PDO n'est prévue dans la partie obligatoire du Jour 3.
- L'autoloading est fourni par un petit chargeur PSR-4 ; Composer appartient à la partie complémentaire du TP.
- La question 6 du bilan est une proposition à adapter à l'expérience réelle.

## Bilan

Les réponses aux sept questions du bilan individuel sont dans `docs/bilan-jour-3.md`.
