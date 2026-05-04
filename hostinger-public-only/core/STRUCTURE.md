# 🚀 TAXI DUE - PROJET LARAVEL 11 RÉORGANISÉ

## ✅ STRUCTURE FINALE DU PROJET

```
my-app/                                    ← DOSSIER PRINCIPAL LARAVEL
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── HomeController.php         ← Page d'accueil
│   │       ├── ReservationController.php  ← Enregistrement réservations
│   │       ├── EstimationController.php   ← Page estimation
│   │       └── AdminController.php        ← Page admin (affiche TOUTES les réservations)
│   └── Models/
│       └── Reservation.php                ← Modèle Eloquent
│
├── database/
│   └── migrations/
│       └── 2024_01_01_000000_create_reservations_table.php
│
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php              ← Layout principal
│       ├── index.blade.php                ← Page d'accueil avec formulaire
│       ├── estimation.blade.php           ← Page estimation
│       └── admin.blade.php                ← Page admin professionnelle
│
├── routes/
│   └── web.php                            ← Routes de l'application
│
├── public/
│   ├── css/
│   │   └── style.css                      ← Styles CSS
│   ├── js/
│   │   ├── main.js                        ← JavaScript principal
│   │   ├── estimation.js                  ← JS pour estimation
│   │   └── admin.js                       ← JS pour admin
│   └── image/
│       ├── image1.png
│       ├── image2.png
│       ├── image3.png
│       ├── image4.png
│       ├── image5.png
│       ├── image6.png
│       └── image7.png
│
├── .env                                   ← Configuration (DB configurée)
├── artisan                                ← CLI Laravel
├── composer.json
└── README.md
```

## 🗄️ BASE DE DONNÉES

### Table: reservations
```sql
CREATE TABLE reservations (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    pickup VARCHAR(255) NOT NULL,
    destination VARCHAR(255) NOT NULL,
    datetime DATETIME NOT NULL,
    message TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

## 🛣️ ROUTES (routes/web.php)

```php
GET  /              → HomeController@index         (Page d'accueil)
GET  /estimation    → EstimationController@index   (Page estimation)
GET  /admin         → AdminController@index        (Page admin - TOUTES les réservations)
POST /reservations  → ReservationController@store  (Enregistrer réservation)
```

## 📦 INSTALLATION

### 1. Créer la base de données
```sql
CREATE DATABASE taxidue;
```

### 2. Aller dans le dossier my-app
```bash
cd c:\laragon\www\taxidue.v2\my-app
```

### 3. Exécuter les migrations
```bash
php artisan migrate
```

### 4. Lancer le serveur
```bash
php artisan serve
```

## 🌐 ACCÈS À L'APPLICATION

- **Page d'accueil**: http://localhost:8000
- **Page estimation**: http://localhost:8000/estimation
- **Page admin**: http://localhost:8000/admin

## 🎯 FONCTIONNALITÉS

### ✅ Page d'accueil (/)
- Formulaire de réservation fonctionnel
- Validation Laravel
- Enregistrement en base de données
- Message de succès
- Design responsive

### ✅ Page Admin (/admin)
- **Affiche TOUTES les réservations** de la base de données
- Statistiques en temps réel :
  - Total des réservations
  - Réservations aujourd'hui
  - Réservations cette semaine
  - Réservations ce mois
- Tableau professionnel avec :
  - ID, Nom, Téléphone
  - Trajet (départ → destination)
  - Date & Heure
  - Message
  - Date de création
- Design moderne avec Tailwind CSS
- Responsive

### ✅ Page Estimation (/estimation)
- Formulaire d'estimation
- Interface simple

## 🔧 COMMANDES UTILES

```bash
# Voir les routes
php artisan route:list

# Créer une migration
php artisan make:migration nom_migration

# Exécuter les migrations
php artisan migrate

# Rollback
php artisan migrate:rollback

# Créer un contrôleur
php artisan make:controller NomController

# Créer un modèle
php artisan make:model NomModel

# Vider le cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

## 📝 FICHIERS NETTOYÉS

Les fichiers suivants à la racine de `taxidue.v2` peuvent être supprimés :
- ❌ index.html
- ❌ estimation.html
- ❌ admin.html
- ❌ css/ (copié dans my-app/public/)
- ❌ js/ (copié dans my-app/public/)
- ❌ image/ (copié dans my-app/public/)

**Tout est maintenant dans `my-app/` !**

## 🎨 ARCHITECTURE MVC

### Models (app/Models/)
- `Reservation.php` - Gère les données des réservations

### Controllers (app/Http/Controllers/)
- `HomeController.php` - Affiche la page d'accueil
- `ReservationController.php` - Enregistre les réservations en BDD
- `EstimationController.php` - Affiche la page d'estimation
- `AdminController.php` - Récupère et affiche TOUTES les réservations

### Views (resources/views/)
- `index.blade.php` - Page d'accueil avec formulaire Laravel
- `estimation.blade.php` - Page d'estimation
- `admin.blade.php` - Page admin avec tableau des réservations
- `layouts/app.blade.php` - Layout principal

## ✨ RÉSUMÉ

✅ Structure Laravel 11 propre et organisée
✅ Architecture MVC complète
✅ Assets correctement placés dans public/
✅ Vues Blade fonctionnelles
✅ Base de données configurée
✅ Routes définies
✅ Page admin affiche TOUTES les réservations
✅ Formulaire enregistre en BDD
✅ Design professionnel et responsive

## 📞 CONTACT
Taxi DUE - Service 24/7
Téléphone: +33 7 58 04 05 94
Email: contact@taxiuno.fr

---
🚀 Projet Laravel 11 - Architecture MVC Professionnelle
