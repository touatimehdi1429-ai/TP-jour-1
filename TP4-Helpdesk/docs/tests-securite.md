# Vérifications de sécurité – TP Jour 4

Ce fichier récapitule les scénarios demandés dans UC-04.6. Les contrôles marqués **automatisés** sont couverts par `tests/run.php`, `tests/security.php` ou `tests/ticket-crud.php`. Les contrôles marqués **manuel** sont à exécuter dans le navigateur après import du schéma et démarrage de MySQL.

| Scénario | Protection | Vérification |
|---|---|---|
| Titre contenant une apostrophe | Requête PDO préparée | **Automatisé côté MySQL** dans `tests/ticket-crud.php` ; le titre doit être relu à l'identique. |
| Texte ressemblant à une injection SQL (`' OR 1=1 --`) | Paramètres séparés du SQL | **Automatisé côté MySQL** dans `tests/ticket-crud.php` ; le texte reste une simple valeur. |
| Formulaire sans jeton CSRF | Jeton de session obligatoire | **Manuel** : retirer le champ `csrf_token`, soumettre, vérifier une réponse HTTP 403. |
| Formulaire avec un mauvais jeton CSRF | `hash_equals()` | **Automatisé** pour la validation du jeton dans `tests/security.php` ; vérifier aussi la réponse 403 dans le navigateur. |
| Titre contenant des balises HTML | `htmlspecialchars()` | **Automatisé** pour l'échappement dans `tests/security.php` ; **manuel** : saisir `<script>alert(1)</script>` comme titre et vérifier que le texte s'affiche sans exécution. |
| Un utilisateur tente d'accéder au ticket d'un autre | Vérification du propriétaire dans le service | **Automatisé** dans `tests/run.php` pour une modification interdite ; vérifier aussi avec deux comptes dans le navigateur. |
| Modification sans connexion | Session obligatoire sur `public/index.php` | **Manuel** : se déconnecter puis ouvrir `index.php`, vérifier la redirection vers `login.php`. |
| Mauvais mot de passe ou e-mail inconnu | `password_verify()` et réponse générique | **Automatisé** dans `tests/run.php` et `tests/authentication.php`. |

Aucune preuve MySQL ni capture phpMyAdmin n'est générée depuis ce projet : elles doivent être produites après l'import réel du schéma sur le poste local.
