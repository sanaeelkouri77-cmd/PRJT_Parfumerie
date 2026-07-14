# Parfumerie

## Description

Parfumerie est une application web développée en PHP orienté objet selon l'architecture MVC. Cette application permet la gestion et la vente de parfums avec un espace administrateur et un espace client.

## Fonctionnalités

### Client

- Consulter les parfums
- Rechercher un parfum
- Filtrer les parfums par saison
- Passer une commande

### Administrateur

- Se connecter
- Ajouter un parfum
- Modifier un parfum
- Supprimer un parfum
- Gérer les commandes
- Gérer les clients

## Technologies utilisées

- PHP (POO)
- MySQL
- HTML5
- CSS3
- JavaScript
- Bootstrap
- Composer (Autoload PSR-4)

## Structure du projet

```
Parfumerie
│
├── admin/
├── auth/
├── config/
├── controllers/
├── models/
├── images/
├── vendor/
├── composer.json
├── database.sql
├── index.php
├── style.css
├── script.js
└── traiter_commande.php
```

## Installation

1. Installer XAMPP.
2. Copier le projet dans le dossier htdocs.
3. Importer le fichier `database.sql` dans phpMyAdmin.
4. Démarrer Apache et MySQL.
5. Exécuter :

```
composer install
```

6. Ouvrir dans le navigateur :

```
http://localhost/Parfumerie
```

## Auteur

Projet réalisé par Sanae EL KOURI dans le cadre d'un projet de développement web.m '