# Gestion des étudiants — PHP & MySQL

## Description

Application web de gestion des étudiants développée avec PHP et MySQL. Elle permet de gérer les informations des étudiants à travers les opérations CRUD (Create, Read, Update, Delete).

L'accès à l'application est protégé par un système d'authentification.

## Fonctionnalités

- Authentification et déconnexion.
- Affichage de la liste des étudiants.
- Ajout d'un étudiant.
- Modification des informations d'un étudiant.
- Suppression d'un étudiant.

## Technologies utilisées

- **PHP** — Traitement côté serveur.
- **MySQL** — Gestion de la base de données.
- **HTML5 / CSS3** — Structure et mise en forme.
- **JavaScript** — Interactions côté client.

## Structure du projet

```text
Gestion-etudiants/
│
├── db/
│   └── dbCnx.php
│
├── css/
│   └── style.css
│
├── js/
│   └── script.js
│
├── index.php
├── authentification.php
├── logout.php
├── etudiants.php
├── add.php
├── update.php
├── delete.php
│
└── README.md
```

## Installation

1. Cloner ou télécharger le projet.
2. Placer le dossier dans le répertoire `htdocs` de XAMPP.
3. Démarrer Apache et MySQL.
4. Créer la base de données MySQL et importer les tables nécessaires.
5. Configurer la connexion à la base de données dans `db/dbCnx.php`.
6. Ouvrir le navigateur et accéder à :

```text
http://localhost/Gestion-etudiants/
```

## Auteur

Projet réalisé dans le cadre de l'apprentissage du développement web avec PHP et MySQL.
