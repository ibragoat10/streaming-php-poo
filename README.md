# Système de Gestion de Streaming Vidéo (PHP POO)

Projet complet de gestion de contenu de streaming réalisé en PHP orienté objet, sans base de données.

## 🚀 Fonctionnalités implémentées

* **Encapsulation :** Toutes les propriétés sont privées ou protégées avec des getters/setters.
* **Héritage :** Les classes `Film` et `Serie` héritent de la classe abstraite `Video`. 
* **Polymorphisme :** Redéfinition des méthodes `afficherDetails()` et `getType()`. 
* **Composition :** Gestion d'objets `Episode` dans les séries et de `Playlist` pour les utilisateurs.
* **Validation :** Gestion des erreurs via des exceptions (ex: notation limitée de 0 à 5). 
* **Interface Graphique :** Affichage dynamique sous forme de catalogue moderne (Style Netflix) avec Bootstrap.

## 📂 Structure du Projet

* `classes/` : Contient toutes les classes logiques (`Video`, `Film`, `Serie`, `Episode`, `Utilisateur`, `Playlist`, `Catalogue`). 
* `autoload.php` : Système d'autoloading pour charger les classes automatiquement.
* `index.php` : Point d'entrée principal avec l'affichage du catalogue.

## 🛠️ Installation

1. Clonez le dépôt : `git clone https://github.com/votre-username/streaming-php-poo.git`
2. Lancez votre serveur local (Laragon, WAMP ou XAMPP).
3. Accédez à `index.php` via votre navigateur.