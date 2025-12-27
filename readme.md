 TP 3 - Création et personnalisation d'un formulaire Symfony

Étudiant
- Nom :SARBOUT Saloua
- Classe : EHEI 2025/2026

 Description du travail
Dans ce TP, j'ai réalisé les tâches suivantes :
1. Mise en place d'un projet Symfony 6.4.
2. Création d'un contrôleur `ProductController` pour afficher une page produit.
3. Création d'un formulaire `CartType` avec les champs :
    - Quantity : de type `IntegerType` (quantité entre 1 et 10).
    - Color : de type `ChoiceType` (choix entre Black, White, Silver).
    - Submit : un bouton de soumission personnalisé avec Bootstrap.
4. Intégration du design Bootstrap 5.3 dans le template Twig.

Comment lancer le projet
- Installer les dépendances : `composer install`
- Lancer le serveur : `symfony server:start`