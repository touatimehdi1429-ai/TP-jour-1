# Bilan – Jour 2

## 1. Pourquoi un ticket ne doit-il pas hériter de User ?
Un ticket n'est pas une personne ni un compte utilisateur. Il est créé par un utilisateur : il possède donc une relation avec `User`, mais n'est pas un `User`.

## 2. Quel est l'intérêt de rendre User abstraite ?
`User` regroupe les informations communes aux profils, sans permettre de créer un utilisateur générique. Il faut créer un profil concret, comme `Client` ou `Technician`.

## 3. Quelle différence existe-t-il entre une classe abstraite et une interface ?
Une classe abstraite peut regrouper des propriétés, un constructeur et du code commun. Une interface définit un contrat de méthodes que les classes qui l'implémentent doivent respecter.

## 4. Pourquoi utiliser une interface pour les notifications ?
`Ticket` et `Comment` ont des données différentes, mais les deux savent produire un message. L'interface leur impose la même méthode `getNotificationMessage()`.

## 5. Quel est l'intérêt du polymorphisme dans une application qui doit évoluer ?
Une même fonction peut traiter plusieurs types d'objets à travers un contrat commun. On peut ajouter une autre classe notifiable sans réécrire cette fonction.

## 6. Pourquoi est-il préférable qu'un service dépende d'une interface plutôt que d'une classe concrète ?
Le service dépend d'un comportement attendu plutôt que d'une seule classe. Cela réduit le couplage et facilite l'ajout ou le remplacement d'implémentations.

## 7. Dans quel cas une relation entre objets est-elle préférable à l'héritage ?
Quand un objet en connaît ou en utilise un autre sans être de la même catégorie. Par exemple, un ticket est associé à son créateur ; il ne doit pas hériter de `User`.
