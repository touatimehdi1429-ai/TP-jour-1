# TP2 – Helpdesk – PHP 8 – Programmation orientée objet

## Présentation

Ce projet réalise le socle obligatoire du TP2 Helpdesk : relations entre objets, héritage avec classe abstraite, interfaces et polymorphisme. L'application fonctionne en ligne de commande et ne nécessite aucune base de données.

## Prérequis

- PHP 8.4 (version attendue dans le TP)
- Un terminal et un éditeur de code

Le code fourni reste compatible avec PHP 8.3.

## Organisation du projet

```text
TP2-Helpdesk/
├── src/
│   ├── Entity/
│   │   ├── User.php
│   │   ├── Client.php
│   │   ├── Technician.php
│   │   ├── Ticket.php
│   │   └── Comment.php
│   ├── Contract/
│   │   └── NotifiableInterface.php
│   ├── Service/
│   │   └── NotificationFunctions.php
│   └── bootstrap.php
├── examples/
│   ├── demo_relations.php
│   ├── demo_inheritance.php
│   └── demo_polymorphism.php
├── tests/
│   ├── TicketTest.php
│   ├── UserTest.php
│   ├── NotificationTest.php
│   ├── bootstrap.php
│   └── run.php
└── docs/
    └── bilan-jour-2.md
```

## Activités obligatoires réalisées

### Activité 1 – Relations entre objets

- `Ticket` conserve une référence vers son créateur (`User`).
- Un ticket peut être affecté à un `Technician`, ou rester sans technicien.
- Les méthodes `assignTo()`, `getAssignedTechnician()` et `unassign()` gèrent l'affectation.
- Un ticket conserve plusieurs objets `Comment` via `addComment()` et `getComments()`.
- Les propriétés restent privées et les relations sont typées.

### Activité 2 – Héritage et classe abstraite

- `User` est une classe abstraite contenant l'identifiant, le nom et l'adresse e-mail.
- `Client` et `Technician` héritent de `User`.
- Les deux classes redéfinissent `getRole()`.
- `Technician` ajoute une spécialité accessible avec `getSpeciality()`.

### Activité 3 – Interface et polymorphisme

- `NotifiableInterface` définit `getNotificationMessage(): string`.
- `Ticket` et `Comment` implémentent cette interface.
- `displayNotification()` accepte le type `NotifiableInterface` et affiche le message sans dépendre de la classe concrète.

## Exécution

Depuis la racine du dossier :

```bash
php examples/demo_relations.php
php examples/demo_inheritance.php
php examples/demo_polymorphism.php
php tests/run.php
```

### Avec XAMPP sous Windows

Si la commande `php` n'est pas reconnue dans PowerShell :

```powershell
& "C:\xampp\php\php.exe" tests/run.php
& "C:\xampp\php\php.exe" examples/demo_relations.php
& "C:\xampp\php\php.exe" examples/demo_inheritance.php
& "C:\xampp\php\php.exe" examples/demo_polymorphism.php
```

## Tests

Le script `tests/run.php` lance les tests des trois activités obligatoires : relations entre objets, héritage et polymorphisme. Les tests utilisent des vérifications explicites et s'arrêtent en cas d'échec.

## Choix de conception

`Ticket` est associé à un `User` créateur et à un `Technician` facultatif : un ticket n'est pas un utilisateur. `User` est abstraite afin d'éviter de créer un profil générique sans rôle précis. L'interface de notification permet de traiter `Ticket` et `Comment` de manière uniforme.

Les activités complémentaires et les défis avancés du TP2 ne sont pas inclus dans ce rendu.
