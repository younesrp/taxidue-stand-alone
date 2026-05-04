# 🚀 INSTALLATION RAPIDE - TAXI DUE

## ⚡ 5 ÉTAPES SIMPLES

### 1️⃣ Créer la base de données
Ouvrez phpMyAdmin et exécutez :
```sql
CREATE DATABASE taxidue;
```

### 2️⃣ Aller dans le dossier du projet
```bash
cd c:\laragon\www\taxidue.v2\my-app
```

### 3️⃣ Exécuter les migrations
```bash
php artisan migrate
```

### 4️⃣ Lancer le serveur
```bash
php artisan serve
```

### 5️⃣ Accéder à l'application
- Page d'accueil: http://localhost:8000
- Page admin: http://localhost:8000/admin
- Page estimation: http://localhost:8000/estimation

## ✅ TEST RAPIDE

1. Allez sur http://localhost:8000
2. Remplissez le formulaire de réservation
3. Cliquez sur "ENVOYER MA DEMANDE"
4. Allez sur http://localhost:8000/admin
5. Vous verrez votre réservation dans le tableau !

## 📁 STRUCTURE

```
my-app/                          ← TOUT EST ICI !
├── app/
│   ├── Http/Controllers/        ← Controllers
│   └── Models/                  ← Models
├── database/migrations/         ← Migrations
├── resources/views/             ← Vues Blade
├── routes/web.php               ← Routes
└── public/                      ← CSS, JS, Images
    ├── css/
    ├── js/
    └── image/
```

## 🎯 ROUTES

- GET `/` → Page d'accueil
- GET `/estimation` → Page estimation
- GET `/admin` → Page admin (TOUTES les réservations)
- POST `/reservations` → Enregistrer réservation

## 🔧 COMMANDES UTILES

```bash
# Voir les routes
php artisan route:list

# Vider le cache
php artisan cache:clear

# Rollback migration
php artisan migrate:rollback

# Créer un contrôleur
php artisan make:controller NomController

# Créer un modèle
php artisan make:model NomModel
```

## ❓ PROBLÈMES ?

### Base de données introuvable
→ Créez la base `taxidue` dans phpMyAdmin

### Erreur APP_KEY
→ Exécutez `php artisan key:generate`

### Page blanche
→ Vérifiez que vous êtes dans `my-app/`
→ Exécutez `php artisan serve`

### Assets ne se chargent pas
→ Vérifiez que css/, js/, image/ sont dans public/

---
✨ Projet Laravel 11 - Prêt à l'emploi !
