# Bilan individuel – Jour 4

1. **Quelle est la différence entre une entité et un repository ?**  
   L'entité représente un objet métier et ses données. Le repository gère l'enregistrement, la recherche, la modification et la suppression de ces objets dans le stockage.

2. **Pourquoi les requêtes SQL ne doivent-elles pas être placées directement dans les contrôleurs ?**  
   Le contrôleur doit coordonner les demandes. Le SQL appartient au repository ; cela évite de mélanger l'affichage, les règles métier et l'accès aux données.

3. **Quel est le rôle de PDO dans l'application ?**  
   PDO fournit une interface PHP pour se connecter à MySQL, préparer et exécuter des requêtes, puis récupérer les résultats.

4. **Quelle différence existe entre une requête préparée et une requête SQL construite par concaténation ?**  
   Avec une requête préparée, le SQL et les valeurs sont transmis séparément. La concaténation incorpore directement les données dans la requête et peut permettre une injection SQL.

5. **Pourquoi utiliser une clé étrangère entre users et tickets ?**  
   Elle garantit qu'un ticket référence un utilisateur existant et protège l'intégrité de la relation entre les deux tables.

6. **Quelle différence existe entre un mot de passe en clair et un mot de passe haché ?**  
   Le mot de passe en clair est lisible tel quel. Le hash est une représentation non réversible utilisée pour vérifier un mot de passe sans stocker sa valeur originale.

7. **À quoi servent password_hash() et password_verify() ?**  
   `password_hash()` génère un hash adapté au stockage. `password_verify()` vérifie le mot de passe saisi par rapport au hash enregistré.

8. **Pourquoi régénérer l'identifiant de session après connexion ?**  
   Pour éviter de conserver un identifiant de session potentiellement connu avant l'authentification et limiter le risque de fixation de session.

9. **Pourquoi un utilisateur ne doit-il pas pouvoir modifier librement le ticket d'un autre utilisateur ?**  
   Pour préserver la confidentialité et l'intégrité des demandes. Le serveur doit vérifier le propriétaire et le rôle de l'utilisateur pour chaque action.

10. **À quoi sert un jeton CSRF ?**  
    Il permet de vérifier qu'une soumission de formulaire provient d'une page de l'application et non d'une requête forgée depuis un autre site.

11. **Quelle différence existe entre validation métier et validation des données reçues du navigateur ?**  
    La validation des données reçues contrôle le format et le type des entrées. La validation métier vérifie que l'opération respecte les règles de l'application, par exemple une priorité autorisée ou un titre obligatoire.

12. **Quel est l'intérêt d'une transaction SQL ?**  
    Une transaction regroupe plusieurs opérations : elles sont validées ensemble avec `COMMIT` ou annulées avec `ROLLBACK` si une étape échoue. Elle permet de conserver la cohérence des données.
