# 🔧 RÉSOLUTION ERREUR DE CONNEXION

## ❌ Erreur actuelle
```
SQLSTATE[HY000] [2002] No connection could be made because the target machine actively refused it
```

## ✅ SOLUTION EN 3 ÉTAPES

### 1️⃣ Démarrer MySQL dans Laragon
1. Ouvrez **Laragon**
2. Cliquez sur **"Start All"** ou **"Démarrer tout"**
3. Vérifiez que MySQL est bien démarré (icône verte)

### 2️⃣ Créer la base de données
1. Dans Laragon, cliquez sur **"Database"** → **"Open"**
2. Cela ouvrira **phpMyAdmin** ou **HeidiSQL**
3. Exécutez cette commande SQL :
```sql
CREATE DATABASE IF NOT EXISTS taxidue;
```

### 3️⃣ Exécuter les migrations
Dans le terminal (dossier `my-app/`) :
```bash
php artisan migrate
```

### 4️⃣ Lancer le serveur
```bash
php artisan serve
```

## 🌐 Accès
- Page d'accueil: http://localhost:8000
- Page admin: http://localhost:8000/admin

## ✅ Vérification
Le fichier `.env` a été modifié :
- `SESSION_DRIVER=file` (au lieu de database)
- `DB_CONNECTION=mysql`
- `DB_DATABASE=taxidue`

## 📝 Alternative : Utiliser SQLite (plus simple)
Si MySQL pose problème, modifiez `.env` :
```
DB_CONNECTION=sqlite
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=taxidue
# DB_USERNAME=root
# DB_PASSWORD=
```

Puis créez le fichier SQLite :
```bash
touch database/database.sqlite
php artisan migrate
```

---
✨ Une fois MySQL démarré et la base créée, tout fonctionnera !
