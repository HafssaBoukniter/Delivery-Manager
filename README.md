# Delivery Manager – Gestion des livraisons

## 📌 Présentation

**Delivery Manager** est une application web de gestion des livraisons permettant d'enregistrer les commandes, de suivre leur état et de les associer à des livreurs.

Le projet repose sur une base de données relationnelle MySQL permettant de stocker, organiser et exploiter les informations relatives aux livraisons et aux livreurs.

## ✨ Fonctionnalités

- **Gestion des livreurs :** Enregistrement des informations des livreurs.
- **Gestion des livraisons :** Ajout, modification et suppression des livraisons avec SQL.
- **Association des livreurs :** Associer chaque livraison à un livreur.
- **Suivi des statuts :** Distinguer les livraisons en attente (Pending) et effectuées (Delivered).
- **Recherche et filtrage :** Rechercher les livraisons par statut, montant, date, description ou livreur.
- **Statistiques :** Calculer les montants totaux, moyens, minimums et maximums des livraisons.
- **Requêtes avancées :** Exploiter les jointures et les fonctions d'agrégation.
- **Interface de saisie :** Ajouter une livraison à travers un formulaire.
- **Sécurité SQL :** Utiliser des requêtes préparées avec PDO.

## 🛠️ Technologies utilisées

- HTML5 : Structure de l'interface.
- CSS3 : Mise en forme et design.
- PHP : Traitement des données côté serveur.
- MySQL : Gestion de la base de données.
- PDO : Connexion à MySQL.
- Apache : Serveur web.
- Docker : Conteneurisation de MySQL et PHP.
- Docker Compose : Gestion des conteneurs.
- VS Code : Environnement de développement.
- Database Client : Gestion et visualisation de la base de données.

## 🗄️ Base de données

Le projet utilise une base de données MySQL nommée `delivery_service`, contenant deux tables :

- **couriers :** Stockage des informations des livreurs.
- **deliveries :** Stockage des informations des livraisons.

Les deux tables sont liées par une clé étrangère `courier_id`.

La relation entre les tables est de type **One-to-Many (1:N)** : un livreur peut effectuer plusieurs livraisons, mais chaque livraison est associée à un seul livreur.

La base de données contient initialement 6 livreurs et 30 livraisons réparties sur plusieurs mois.

## 📐 Schéma ERD

![Schéma ERD](images/ERD.png)

## ⚙️ Installation et lancement

### Prérequis

- Git
- Docker
- Docker Compose

### 1. Cloner le projet

```bash
git clone https://github.com/HafssaBoukniter/Delivery-Manager.git
```

### 2. Accéder au dossier

```bash
cd Delivery-Manager
```

### 4. Lancer les conteneurs Docker

```bash
docker compose up -d --build
```

Cette commande permet de construire et de démarrer les services MySQL et PHP.

### 5. Vérifier les conteneurs

```bash
docker ps
```

Les deux conteneurs utilisés sont :

| Conteneur | Service | Port |
|---|---|---|
| `my-base` | MySQL 8.4 | 3306 |
| `my-php` | PHP / Apache | 8080 |

### 6. Se connecter à MySQL

```bash
docker exec -it my-base mysql -u root -p
```

### 7. Utiliser la base de données

La base de données est créée automatiquement par Docker lors de la première initialisation grâce à la variable `MYSQL_DATABASE`.

```sql
SHOW DATABASES;

USE delivery_service;
```

Quitter MySQL :

```sql
EXIT;
```

### 8. Importer les fichiers SQL

Depuis le terminal, à la racine du projet, après le démarrage complet de MySQL :

Créer les tables :

```bash
docker exec -i my-base sh -c 'mysql -u root -p"$MYSQL_ROOT_PASSWORD" delivery_service' < database/database.sql
```

Insérer les données :

```bash
docker exec -i my-base sh -c 'mysql -u root -p"$MYSQL_ROOT_PASSWORD" delivery_service' < database/insert.sql
```

Ces commandes sont à exécuter lors de l'initialisation de la base de données.

### 9. Vérifier les données

```bash
docker exec -it my-base mysql -u root -p
```

```sql
USE delivery_service;

SHOW TABLES;

SELECT * FROM couriers;

SELECT * FROM deliveries;
```

### 10. Vérifier PHP

Afficher la version de PHP :

```bash
docker exec -it my-php php -v
```

Vérifier les extensions PHP installées :

```bash
docker exec -it my-php php -m
```

Les extensions `PDO` et `pdo_mysql` permettent la communication entre PHP et MySQL.

### 11. Connexion PHP à MySQL

La connexion à la base de données est réalisée dans le fichier `php/test-connexion.php` avec PDO.

Les informations de connexion sont récupérées depuis les variables d'environnement définies dans le fichier `.env`.

Le nom d'hôte `db` correspond au service MySQL défini dans `compose.yaml`.

### 12. Accéder à l'application

Le serveur PHP avec Apache est lancé automatiquement avec Docker Compose.

Ouvrir le navigateur à l'adresse suivante :

[http://localhost:8080](http://localhost:8080)

### 13. Consulter les logs Docker

```bash
docker compose logs
```

Consulter les logs de PHP :

```bash
docker logs my-php
```

Consulter les logs de MySQL :

```bash
docker logs my-base
```

### 14. Arrêter les conteneurs

```bash
docker compose down
```

Les données MySQL sont conservées grâce au volume Docker `mysql_data`.


## 📁 Structure du projet

```text
Delivery-Manager/
├── database/
│   ├── bonus.sql
│   ├── database.sql
│   ├── delivery_statistics.sql
│   ├── insert.sql
│   ├── select_queries.sql
│   └── update-delete.sql
│
├── images/
│   ├── ERD.png
│   └── website_screen.png
│
├── php/
│   ├── index.php
│   └── test-connexion.php
│
├── .env
├── .gitignore
├── compose.yaml
├── Dockerfile
└── README.md
```

## 🖥️ Interface de l'application

L'application propose un formulaire permettant d'enregistrer une nouvelle livraison avec les informations suivantes :

- Référence de la commande.
- Description de la commande.
- Montant en DH.
- Date de livraison.
- Statut de la livraison.
- Livreur responsable.

Les données du formulaire sont envoyées à PHP avec la méthode `POST`, puis enregistrées dans la base de données MySQL à l'aide d'une requête préparée.

Après l'enregistrement, un message de confirmation est affiché.

![Formulaire de livraison](images/website_screen.png)

## 🔐 Sécurité

- Utilisation de PDO pour la connexion à MySQL.
- Utilisation de `prepare()` et `execute()` pour prévenir les injections SQL.
- Utilisation des variables d'environnement pour les informations de connexion.
- Protection du fichier `.env` avec `.gitignore`.
- Respect des contraintes et de l'intégrité des données.
- Validation HTML des champs obligatoires du formulaire.
- Utilisation de `htmlspecialchars()` pour sécuriser l'affichage du message de confirmation.

## 🎯 Objectifs du projet

Ce projet a pour objectif de mettre en pratique :

- La conception d'une base de données relationnelle.
- La manipulation des données avec SQL.
- Les opérations CRUD.
- Les clés primaires et étrangères.
- Les contraintes SQL.
- Les jointures et les fonctions d'agrégation.
- La conteneurisation avec Docker.
- La connexion entre PHP et MySQL avec PDO.
- La communication entre le Front-End et le Back-End.
- La sécurisation des requêtes SQL.

---

**Delivery Manager – Simplifier la gestion des livraisons.**

**Réalisé par Hafssa Boukniter**