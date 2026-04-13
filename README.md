# Terrific Coffee — Gestion des Ventes
Application web PHP/MySQL — Projet BTS 2025

---

## Prérequis
- PHP >= 8.0
- MySQL >= 5.7 ou MariaDB
- Apache avec mod_rewrite activé (XAMPP / WAMP / Laragon)

---

## Installation

### 1. Placer le projet
Copier le dossier `terrific_coffee/` dans :
- **XAMPP** : `C:/xampp/htdocs/terrific_coffee/`
- **WAMP**  : `C:/wamp64/www/terrific_coffee/`
- **Laragon**: `C:/laragon/www/terrific_coffee/`

### 2. Créer la base de données
1. Ouvrir **phpMyAdmin** → `http://localhost/phpmyadmin`
2. Cliquer sur **Importer**
3. Choisir le fichier `sql/terrific_coffee.sql`
4. Cliquer sur **Exécuter**

### 3. Configurer la connexion
Ouvrir `config/database.php` et adapter si besoin :
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'terrific_coffee');
define('DB_USER', 'root');
define('DB_PASS', '');  // Votre mot de passe MySQL
```

### 4. Lancer l'application
Ouvrir le navigateur :
```
http://localhost/terrific_coffee/
```

---

## Comptes de test

| Login     | Mot de passe | Rôle          |
|-----------|-------------|---------------|
| admin     | password    | Administrateur|
| rodrigue  | password    | Caissier      |
| aissatou  | password    | Caissier      |

> **Note** : Les mots de passe sont hashés avec `password_hash()` PHP.
> Le hash dans la BDD correspond au mot de passe `password`.

---

## Structure du projet
```
terrific_coffee/
├── index.php              ← Routeur principal
├── .htaccess              ← Réécriture URL
├── config/
│   └── database.php       ← Paramètres BDD
├── app/
│   ├── controllers/       ← Contrôleurs MVC
│   ├── models/            ← Modèles (SQL)
│   └── views/             ← Vues HTML/PHP
├── public/
│   ├── css/style.css      ← Styles
│   └── js/app.js          ← Scripts
└── sql/
    └── terrific_coffee.sql← Script BDD
```

---

## Fonctionnalités
- Connexion sécurisée (sessions PHP)
- Tableau de bord avec statistiques
- Caisse (enregistrement de ventes avec panier)
- Gestion des produits + alertes stock faible
- Gestion des clients + historique achats
- Gestion des catégories
- Rapports et statistiques
- Interface responsive (ordinateur, tablette, mobile)
- Mise à jour automatique du stock à chaque vente
- Annulation de vente avec remise en stock

---

## Technologies utilisées
- **PHP 8** natif — Pattern MVC
- **MySQL** — Base de données relationnelle
- **HTML5 / CSS3** — Interface responsive
- **JavaScript** — Caisse interactive (panier)
- **PDO** — Accès sécurisé à la BDD

---

*Projet BTS — Terrific Coffee © 2025*
