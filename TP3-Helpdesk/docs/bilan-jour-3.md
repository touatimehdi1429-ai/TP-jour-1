# Bilan individuel – Jour 3

1. **Quelle est la différence entre une entité et un repository ?**  
   Une entité représente un objet métier et ses données, par exemple un ticket. Un repository gère l'enregistrement, la recherche, la liste et la suppression de ces entités.

2. **Pourquoi le service ne doit-il pas contenir de SQL ?**  
   Le service doit appliquer les règles métier sans dépendre du stockage. Ainsi, le repository en mémoire pourra être remplacé par un repository MySQL sans réécrire les règles métier.

3. **Quel est le rôle du contrôleur ?**  
   Le contrôleur reçoit les demandes, appelle les méthodes du service et retourne un résultat exploitable. Il ne contient pas les règles métier et n'accède pas directement au repository.

4. **Pourquoi le service dépend-il d'une interface ?**  
   L'interface définit les opérations disponibles sans imposer leur implémentation. Le service peut donc fonctionner avec plusieurs types de repositories.

5. **Quel avantage apporte l'injection de dépendances ?**  
   Elle permet de fournir au service le repository dont il a besoin depuis l'extérieur. Le service ne crée pas lui-même son stockage et devient plus facile à tester et à faire évoluer.

6. **Quelle difficulté avez-vous rencontrée aujourd'hui ?**  
   Le point délicat est de bien séparer les responsabilités : les données dans les entités, l'accès aux données dans le repository, les règles dans le service et la coordination dans le contrôleur.

7. **Quelle amélioration proposeriez-vous pour la prochaine version du Helpdesk ?**  
   Remplacer le stockage temporaire en mémoire par une base MySQL avec PDO, tout en conservant autant que possible le service et le contrôleur.

> La réponse à la question 6 est une proposition à personnaliser selon la difficulté réellement rencontrée pendant le TP.
