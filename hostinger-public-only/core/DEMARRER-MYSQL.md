# ⚠️ MYSQL N'EST PAS DÉMARRÉ

## 🔴 ERREUR
```
No connection could be made because the target machine actively refused it
```

## ✅ SOLUTION : Démarrer MySQL dans Laragon

### Étape 1 : Ouvrir Laragon
1. Cherchez **"Laragon"** dans le menu Démarrer
2. Ouvrez l'application Laragon

### Étape 2 : Démarrer tous les services
1. Dans Laragon, cliquez sur le bouton **"Start All"** (ou "Démarrer tout")
2. Attendez que les services démarrent (icônes vertes)
3. Vérifiez que **MySQL** est bien démarré

### Étape 3 : Créer la base de données
1. Dans Laragon, cliquez sur **"Database"**
2. Sélectionnez **"Open"** ou **"phpMyAdmin"**
3. Dans phpMyAdmin :
   - Cliquez sur l'onglet **"SQL"**
   - Copiez-collez ce code :
   ```sql
   CREATE DATABASE IF NOT EXISTS taxidue;
   ```
   - Cliquez sur **"Exécuter"**

### Étape 4 : Exécuter les migrations
Dans le terminal (dossier `my-app/`) :
```bash
php artisan migrate
```

### Étape 5 : Actualiser la page
Retournez sur **http://localhost:8000/admin**

---

## 🆘 Si MySQL ne démarre pas

### Vérifier le port 3306
MySQL utilise le port 3306. Si un autre programme l'utilise :
1. Dans Laragon → Menu → MySQL → Change port
2. Changez pour 3307
3. Modifiez `.env` : `DB_PORT=3307`

### Réinstaller MySQL
1. Dans Laragon → Menu → MySQL → Remove
2. Puis → MySQL → Install

---

## 📝 Vérification rapide

Pour vérifier si MySQL fonctionne, dans le terminal :
```bash
php artisan tinker
```

Puis tapez :
```php
DB::connection()->getPdo();
```

Si ça fonctionne, vous verrez : `PDO {#...}`
Si ça échoue, MySQL n'est pas démarré.

---

✨ Une fois MySQL démarré, tout fonctionnera !
