# YouShop – ShopManager

ShopManager est une application web e-commerce développée en PHP procédural avec une base de données MySQL.

Elle répond au besoin d'une entreprise qui présente ses produits sur les réseaux sociaux et gère son catalogue à la main. L'application centralise ce catalogue et le rend accessible aux clients depuis leurs différents appareils. Elle comprend deux parties :

- **Le frontoffice** : les visiteurs consultent le catalogue, recherchent et filtrent les produits, puis gèrent leur panier sans créer de compte.
- **Le backoffice** : le gestionnaire gère les produits, les catégories et les tags.

Projet individuel réalisé à YouCode, du 21 au 25 décembre 2026.

## Sommaire

- [Fonctionnalités](#fonctionnalités)
- [Technologies](#technologies)
- [Installation](#installation)
- [Base de données](#base-de-données)
- [Structure du projet](#structure-du-projet)
- [Sécurité](#sécurité)
- [Gestion de projet](#gestion-de-projet)
- [Auteur](#auteur)

## Fonctionnalités

Les cases cochées sont disponibles, les autres sont en cours de développement.

### Frontoffice

- [ ] **US-01** : consulter le catalogue (image, nom, prix, catégorie, tags) et la page de détails d'un produit
- [ ] **US-02** : rechercher par nom et filtrer par catégorie et par tag, avec des filtres combinables
- [ ] **US-03** : ajouter des produits au panier sans compte ; la quantité augmente si le produit est déjà présent
- [ ] **US-04** : modifier une quantité, supprimer un article ou vider le panier
- [ ] **US-05** : voir le sous-total par produit, le montant total et le nombre d'articles
- [ ] **US-06** : conserver le panier pendant la navigation grâce à la session PHP

### Backoffice

- [x] **US-07** : ajouter, consulter, modifier et supprimer des catégories
- [ ] **US-08** : ajouter, consulter, modifier et supprimer des tags
- [ ] **US-09** : gérer les produits, avec une catégorie et plusieurs tags par produit
- [ ] **Images** : envoyer l'image d'un produit, avec contrôle du type et de la taille
- [ ] **US-10** : valider les formulaires côté client et côté serveur, avec des messages d'erreur et de confirmation

## Technologies

| Rôle | Technologie |
| --- | --- |
| Back-end | PHP procédural, PDO |
| Base de données | MySQL |
| Front-end | HTML, Bootstrap 6 (alpha, via CDN) |
| Gestion de version | Git, GitHub |

## Installation

### Prérequis

- PHP 7.3 ou plus récent, avec l'extension `pdo_mysql`
- MySQL 8.0.13 ou plus récent
- Git
- Une connexion Internet, car Bootstrap est chargé depuis un CDN

### 1. Cloner le dépôt

```bash
git clone https://github.com/OmarJador/YouShop-shopmanager.git
cd YouShop-shopmanager
```

### 2. Importer la base de données

Exécuter les deux scripts dans cet ordre, depuis la racine du projet :

```bash
mysql -u root --default-character-set=utf8mb4 -e "source database/db.sql"
mysql -u root --default-character-set=utf8mb4 shopmanager -e "source database/insertion.sql"
```

Ajouter `-p` après `root` si l'utilisateur MySQL a un mot de passe.

Le premier script crée la base `shopmanager` et ses tables. Le second ajoute les données de test : 5 catégories, 5 tags et 20 produits. Les deux fichiers peuvent aussi être importés avec TablePlus ou phpMyAdmin.

### 3. Configurer la connexion

Par défaut, `database.php` se connecte à `localhost` avec l'utilisateur `root` sans mot de passe. Adapter cette ligne si nécessaire :

```php
$conn = new PDO ("mysql:host=localhost;dbname=shopmanager", "root","");
```

### 4. Lancer l'application

```bash
php -S localhost:8000
```

Gestion des catégories : <http://localhost:8000/admin-categories/categories.php>

## Base de données

| Table | Contenu |
| --- | --- |
| `categories` | Nom et description des catégories |
| `tags` | Nom des tags |
| `produits` | Nom, description, prix, stock, image, date de création et catégorie |
| `associer` | Table de liaison entre les produits et les tags |

- Un produit appartient à une seule catégorie.
- Un produit peut avoir plusieurs tags, et un tag peut concerner plusieurs produits.
- La suppression d'un produit ou d'un tag supprime aussi ses associations.
- Une catégorie qui contient encore des produits ne peut pas être supprimée.

### Modélisation

- [MCD](docs/mcd.jpg)
- [MLD](docs/mld.jpg)
- [ERD](docs/erd.png)

![Modèle logique de données](docs/mld.jpg)

## Structure du projet

```text
YouShop-shopmanager/
├── admin-categories/                  # Backoffice : catégories
│   ├── categories.php                 # Page principale
│   ├── categories-affichage.php       # Affichage
│   ├── categories-ajout.php           # Ajout
│   ├── categories-modification.php    # Modification
│   └── categories-suppression.php     # Suppression
├── database/
│   ├── db.sql                         # Création de la base et des tables
│   ├── insertion.sql                  # Données de test
│   └── requetes.sql                   # Requêtes de test
├── docs/                              # MCD, MLD et ERD
├── images/                            # Images des produits
├── database.php                       # Connexion PDO
├── navbar.php                         # Barre de navigation partagée
└── README.md
```

## Sécurité

- Requêtes préparées avec PDO contre les injections SQL
- Affichage des données avec `htmlspecialchars()` contre les failles XSS

## Gestion de projet

Le travail est organisé en user stories, suivies dans le [tableau GitHub Projects](https://github.com/users/OmarJador/projects/5) et les [issues du dépôt](https://github.com/OmarJador/YouShop-shopmanager/issues). Il est réparti en cinq étapes :

1. **J1** : modélisation et base de données
2. **J2** : catégories et tags
3. **J3** : produits
4. **J4** : catalogue et filtrage
5. **J5** : panier et finalisation

Le développement se fait sur la branche `develop`, fusionnée dans `main` par pull request.

## Auteur

**Omar Jador** – [GitHub](https://github.com/OmarJador)
