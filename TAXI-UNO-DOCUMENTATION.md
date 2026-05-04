# 🚀 TAXI UNO + ADMIN MULTI-SITE - DOCUMENTATION COMPLÈTE

## ✅ STRUCTURE CRÉÉE

```
my-app/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/
│   │   │   ├── AdminDueController.php      ✅ Admin Taxi Due
│   │   │   ├── AdminUnoController.php      ✅ Admin Taxi Uno
│   │   │   └── AdminAllController.php      ✅ Super Admin (tous sites)
│   │   ├── TaxiUno/
│   │   │   ├── HomeController.php          ✅
│   │   │   ├── ReservationController.php   ✅
│   │   │   └── AdminController.php         ✅
│   │   ├── HomeController.php              ✅ Taxi Due
│   │   ├── ReservationController.php       ✅ Taxi Due
│   │   └── AdminController.php             ✅ Taxi Due
│   └── Models/
│       ├── TaxiDueReservation.php          ✅
│       └── TaxiUnoReservation.php          ✅
│
├── database/migrations/
│   ├── 2024_01_02_000000_create_taxi_due_reservations_table.php  ✅
│   └── 2024_01_02_000001_create_taxi_uno_reservations_table.php  ✅
│
├── resources/views/
│   ├── taxiuno/
│   │   ├── index.blade.php                 📝 À créer
│   │   └── admin.blade.php                 📝 À créer
│   ├── admin/
│   │   ├── due.blade.php                   📝 À créer
│   │   ├── uno.blade.php                   📝 À créer
│   │   └── all.blade.php                   📝 À créer
│   ├── index.blade.php                     ✅ Taxi Due
│   └── admin.blade.php                     ✅ Taxi Due
│
├── public/
│   └── css/
│       └── uno.css                         ✅ Thème bleu
│
└── routes/web.php                          ✅ Toutes les routes
```

## 🗄️ BASE DE DONNÉES

### Table 1: taxi_due_reservations
```sql
CREATE TABLE taxi_due_reservations (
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

### Table 2: taxi_uno_reservations
```sql
CREATE TABLE taxi_uno_reservations (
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

## 🛣️ ROUTES

| Méthode | URL                  | Controller                    | Description                |
|---------|----------------------|-------------------------------|----------------------------|
| GET     | /                    | HomeController                | Page Taxi Due              |
| POST    | /reservations        | ReservationController         | Réservation Taxi Due       |
| GET     | /admin               | AdminController               | Admin Taxi Due (ancien)    |
| GET     | /uno                 | TaxiUno\HomeController        | Page Taxi Uno              |
| POST    | /uno/reservations    | TaxiUno\ReservationController | Réservation Taxi Uno       |
| GET     | /admin/due           | Admin\AdminDueController      | Admin Taxi Due             |
| GET     | /admin/uno           | Admin\AdminUnoController      | Admin Taxi Uno             |
| GET     | /admin/all           | Admin\AdminAllController      | Super Admin (tous sites)   |

## 🎨 CHARTE GRAPHIQUE TAXI UNO

### Couleurs
- **Primaire**: #0066CC (Bleu moderne)
- **Secondaire**: #003D7A (Bleu marine)
- **Accent**: #00A3E0 (Bleu électrique)
- **Light**: #E6F2FF (Bleu clair)
- **Dark**: #001F3F (Bleu foncé)

### Logo
**TAXI UNO** (au lieu de TAXI DUE)

## 📝 VUES À CRÉER

### 1. taxiuno/index.blade.php
Copier `index.blade.php` et modifier :
- Remplacer "TAXI DUE" par "TAXI UNO"
- Changer les couleurs rouge → bleu
- Utiliser `uno.css`
- Action du formulaire : `route('taxiuno.reservations.store')`

### 2. admin/due.blade.php
Copier `admin.blade.php` et modifier :
- Titre : "Admin - Taxi Due"
- Couleur header : Rouge
- Affiche uniquement `taxi_due_reservations`

### 3. admin/uno.blade.php
Copier `admin.blade.php` et modifier :
- Titre : "Admin - Taxi Uno"
- Couleur header : Bleu
- Affiche uniquement `taxi_uno_reservations`

### 4. admin/all.blade.php
Nouveau tableau avec colonne "Site" :
- Badge rouge pour Taxi Due
- Badge bleu pour Taxi Uno
- Affiche TOUTES les réservations des 2 sites

## 🚀 INSTALLATION

### 1. Exécuter les migrations
```bash
cd c:\laragon\www\taxidue.v2\my-app
php artisan migrate
```

### 2. Créer les vues manquantes
Utilisez les templates fournis ci-dessous

### 3. Tester les routes
- Taxi Due: http://localhost:8000
- Taxi Uno: http://localhost:8000/uno
- Admin Due: http://localhost:8000/admin/due
- Admin Uno: http://localhost:8000/admin/uno
- Super Admin: http://localhost:8000/admin/all

## 📋 TEMPLATE ADMIN ALL (admin/all.blade.php)

```blade
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin - Tous les sites</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <header class="bg-gradient-to-r from-purple-600 to-purple-800 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-6">
            <h1 class="text-3xl font-bold text-white">
                <i class="fas fa-crown mr-3"></i>
                Super Admin - Tous les sites
            </h1>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-8">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <table class="min-w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-left">Nom</th>
                        <th class="px-6 py-4 text-left">Téléphone</th>
                        <th class="px-6 py-4 text-left">Trajet</th>
                        <th class="px-6 py-4 text-left">Date</th>
                        <th class="px-6 py-4 text-left">Message</th>
                        <th class="px-6 py-4 text-left">Site</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($allReservations as $reservation)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">{{ $reservation->name }}</td>
                        <td class="px-6 py-4">{{ $reservation->phone }}</td>
                        <td class="px-6 py-4">
                            <div>{{ $reservation->pickup }}</div>
                            <div>→ {{ $reservation->destination }}</div>
                        </td>
                        <td class="px-6 py-4">{{ $reservation->datetime->format('d/m/Y H:i') }}</td>
                        <td class="px-6 py-4">{{ $reservation->message ?: '-' }}</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-bold
                                {{ $reservation->site_badge === 'red' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ $reservation->site }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
```

## ✅ RÉSUMÉ

✅ **2 tables distinctes** créées
✅ **2 modèles** créés
✅ **Controllers** pour Taxi Uno créés
✅ **3 controllers admin** créés
✅ **Routes** configurées
✅ **CSS bleu** pour Taxi Uno créé
✅ **Architecture MVC** propre

📝 **À faire** : Créer les 5 vues Blade manquantes en copiant les templates existants

---
🚀 **Projet Multi-Site Laravel 11 - Prêt !**
