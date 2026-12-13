# Projet Helpdesk – TP Jour 4

## Objectif

Rendre le projet Helpdesk persistant avec MySQL et PDO, mettre en place les opérations CRUD des tickets, l'authentification par session et les protections principales des formulaires. Ce dossier contient uniquement la **partie obligatoire** UC-04.1 à UC-04.6 du TP Jour 4. Les exercices complémentaires (transactions, pagination, filtres, index avancés) et les défis avancés ne sont pas inclus.

## Prérequis

- PHP 8.3 ou supérieur conseillé ; le sujet demande PHP 8.4.
- MySQL ou MariaDB démarré (XAMPP convient).
- Extensions PHP `PDO` et `pdo_mysql` activées.
- Git et un navigateur web.

Vérifier les extensions dans PowerShell :

```powershell
& "C:\xampp\php\php.exe" -m | findstr /I /C:"PDO" /C:"pdo_mysql"
```

La commande doit afficher `PDO` et `pdo_mysql`.

## Architecture

```text
TP4-Helpdesk/
├── app/
│   ├── Controllers/       # Coordonne les demandes web
│   ├── Database/          # Connexion PDO centralisée
│   ├── Entities/          # User et Ticket
│   ├── Repositories/      # SQL préparé et CRUD
│   ├── Security/          # Session, CSRF et échappement HTML
│   └── Services/          # Règles métier et authentification
├── config/bootstrap.php
├── database/schema.sql
├── database/seed.php
├── public/                # Seul dossier exposé par le serveur web
├── templates/             # Formulaires et affichage HTML
├── tests/                 # Tests hors base et tests MySQL
├── .env.example
└── README.md
```

## 1. Créer la base

1. Démarrez **Apache** et **MySQL** dans XAMPP.
2. Ouvrez `http://localhost/phpmyadmin`.
3. Importez `database/schema.sql`.

Le script crée la base `helpdesk`, les tables `users` et `tickets`, la clé étrangère entre un ticket et son créateur, les contraintes `UNIQUE` et les index. Les mots de passe sont stockés sous forme de hash.

## 2. Configurer PDO

Copiez `.env.example` et nommez la copie `.env`, à la racine de `TP4-Helpdesk`. Adaptez `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` et `DB_PASSWORD` à votre installation locale.

**Ne publiez jamais `.env` sur GitHub.** Seul `.env.example` est versionné. La classe `Database` centralise une connexion PDO avec `utf8mb4`, le mode exception et les requêtes préparées non émulées.

## 3. Créer un utilisateur de test

Dans PowerShell, depuis la racine `TP4-Helpdesk`, définissez temporairement l'e-mail et le mot de passe de votre compte local :

```powershell
$env:HELPDESK_SEED_EMAIL = "alice@example.com"
$env:HELPDESK_SEED_PASSWORD = Read-Host "Choisissez un mot de passe de test (12 caractères minimum)"
# Facultatif : user (par défaut), technician ou admin
# $env:HELPDESK_SEED_ROLE = "technician"
& "C:\xampp\php\php.exe" database/seed.php
Remove-Item Env:HELPDESK_SEED_EMAIL
Remove-Item Env:HELPDESK_SEED_PASSWORD
Remove-Item Env:HELPDESK_SEED_ROLE -ErrorAction SilentlyContinue
```

Le script utilise `password_hash()` puis insère l'utilisateur avec une requête préparée. Il ne contient aucun mot de passe codé en dur. Conservez le mot de passe choisi uniquement pour vos tests locaux. Par défaut, le rôle est `user`. Pour créer un compte technicien ou administrateur de test, définissez également `$env:HELPDESK_SEED_ROLE = "technician"` ou `"admin"` avant d'exécuter le script.

## 4. Lancer l'application

Depuis la racine `TP4-Helpdesk` :

```powershell
& "C:\xampp\php\php.exe" -S 127.0.0.1:8000 -t public
```

Ouvrez `http://127.0.0.1:8000/login.php` et connectez-vous avec les identifiants créés à l'étape précédente.

Le compte de rôle `user` voit et gère ses propres tickets. Les rôles `technician` et `admin` peuvent consulter la liste globale et modifier les statuts. La suppression est autorisée au propriétaire de son ticket et à l'administrateur.

## 5. Fonctionnalités

- Schéma MySQL `users` et `tickets`, relations, index et contraintes d'intégrité.
- Connexion PDO centralisée et configuration locale exclue de Git.
- `TicketRepository` : `findAll`, `findById`, `findByUserId`, `create`, `update`, `delete`.
- `UserRepository` : recherche par e-mail et par identifiant.
- `TicketService` : validation du titre, de la description, de la priorité, de l'existence du demandeur et des droits d'accès.
- `AuthService` : vérification par `password_verify()`.
- Formulaire de connexion, session, régénération de l'identifiant de session et déconnexion.
- Requêtes préparées, échappement HTML, jeton CSRF et restriction des actions aux requêtes POST.
- Contrôle serveur des droits sur les tickets ; masquer un bouton ne constitue jamais la seule protection.

## 6. Tests

Tests sans MySQL (doubles de repositories et contrôle de sécurité) :

```powershell
& "C:\xampp\php\php.exe" tests/run.php
& "C:\xampp\php\php.exe" tests/security.php
```

Tests d'intégration nécessitant MySQL démarré, le schéma importé et `.env` configuré :

```powershell
& "C:\xampp\php\php.exe" tests/ticket-crud.php
& "C:\xampp\php\php.exe" tests/authentication.php
```

Ces deux derniers scripts créent des utilisateurs temporaires et les suppriment après les tests. Ils doivent être exécutés uniquement sur votre base de développement `helpdesk`. Les contrôles CSRF, XSS, droits et accès sans session sont aussi listés dans `docs/tests-securite.md` pour une vérification manuelle dans le navigateur.

## Sécurité et limites

- Les secrets locaux ne sont pas versionnés ; `.env.example` ne contient que des valeurs d'exemple.
- Les formulaires POST vérifient un jeton CSRF ; les données HTML sont échappées avec `htmlspecialchars()`.
- Les mots de passe ne sont jamais comparés en clair ni conservés dans la session.
- Le serveur doit exposer uniquement le dossier `public/`.
- La connexion réelle à MySQL et les tests CRUD/authentification doivent être exécutés sur le poste local avec `pdo_mysql` et MySQL actifs. Ils ne peuvent pas être validés dans un environnement sans pilote MySQL.
