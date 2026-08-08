# Application Web de Gestion de Produits & Catégories (PHP / PDO)

> Application web dynamique de gestion de stock/catalogue permettant d'administrer des produits, des catégories et des utilisateurs avec une architecture sécurisée via PHP/PDO et MySQL.

---

 Fonctionnalités principales

Gestion du Catalogue (CRUD)
* **Produits :** 
  * Création, affichage, modification et suppression de produits (Nom, Prix, Description, Quantité).
  * **Association dynamique :** Attribution de chaque produit à une catégorie spécifique.
* **Catégories :** 
  * Création et gestion des catégories de produits (ex: *Électronique, Vêtements, Maison*).
  * Suppression protégée (gestion des contraintes de clés étrangères).

 Espace Utilisateurs & Sécurité
* **Authentification :** Module de connexion sécurisé avec gestion des sessions PHP.
* **Sécurité des données :** 
  * Requêtes préparées avec **PDO** contre les injections SQL.
  * Validation et nettoyage des données saisies dans les formulaires (`htmlspecialchars`).

---

Stack Technique
* **Back-end :** PHP 8, MySQL
* **Accès aux données :** PDO (PHP Data Objects)
* **Front-end :** HTML5, CSS3

---
 Structure de la Base de Données (SGBD MySQL)
* `utilisateurs` : Identifiants, mots de passe et rôles.
* `categories` : Identifiant (`id_categorie`), Nom de la catégorie.
* `produits` : Informations sur le produit et clé étrangère (`id_categorie`) liée à la table `categories`.

