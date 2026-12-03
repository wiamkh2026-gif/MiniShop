# MiniShop - Mini-projet PHP 8 & PDO

Application web de boutique en ligne réalisée en PHP 8 natif avec MySQL/MariaDB via PDO, HTML5 et CSS3.

## Structure du projet

- `config/db.php` : connexion PDO centralisée (`PDO::ERRMODE_EXCEPTION`).
- `includes/` : initialisation de session, authentification, gestion des cookies, formatage des textes/prix/slugs, en-tête et pied de page.
- `modeles/` : fonctions d'accès aux données (produits, utilisateurs, commandes avec transaction PDO).
- `admin/` : interface CRUD réservée à l'administrateur (ajout, modification, suppression de produits).
- `assets/css/style.css` : feuille de style claire par défaut avec prise en charge du thème sombre.
- `minishop.sql` : structure des tables et jeu de données de test (10 produits, 2 utilisateurs).

## Installation (XAMPP / WAMP)

1. Copier le dossier `MiniShop` dans le répertoire web du serveur local (`htdocs` pour XAMPP ou `www` pour WAMP).
2. Ouvrir phpMyAdmin et importer le fichier `minishop.sql` (la base `minishop` et les tables sont créées automatiquement).
3. Vérifier si nécessaire les paramètres de connexion dans `config/db.php` (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`).
4. Accéder à l'application depuis le navigateur à l'adresse `http://localhost/MiniShop/`.

## Comptes de test

| Rôle | E-mail | Mot de passe |
| --- | --- | --- |
| Administrateur | `admin@minishop.ma` | `admin123` |
| Client | `sara@minishop.ma` | `client123` |

## Fonctionnalités réalisées

- **Authentification par sessions** : inscription, connexion avec régénération d'identifiant de session, déconnexion avec destruction complète de la session, protection des pages `panier.php`, `commandes.php` et `admin/*`.
- **Catalogue de produits** : affichage des produits depuis MySQL, recherche insensible à la casse par mot-clé, descriptions tronquées à 100 caractères, génération automatique de slugs uniques et formatage des prix en MAD.
- **Administration (CRUD)** : ajout, modification et suppression de produits réservés au rôle `admin`.
- **Panier et commandes** : panier stocké dans `$_SESSION['panier']` (`id_produit => quantite`), calcul des sous-totaux et du total général via les fonctions de tableaux PHP, enregistrement de la commande et de ses lignes dans une transaction PDO avec mise à jour du stock, puis historique des commandes.
- **Préférences par cookies** : mémorisation du thème clair/sombre pendant 30 jours, dernière recherche mémorisée (avec option d'effacement), 3 derniers produits consultés encodés en JSON dans un cookie, et option « Se souvenir de mon e-mail » sur la page de connexion.
- **Sécurité** : hachage des mots de passe (`password_hash` / `password_verify`), requêtes préparées PDO, échappement HTML (`htmlspecialchars`), cookies `httponly` et `samesite=Lax`, protection CSRF sur les formulaires POST.
