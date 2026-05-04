# Deploiement Hostinger

Le script [prepare-hostinger.ps1](C:/laragon/www/taxidue_standalone/prepare-hostinger.ps1) genere un dossier `hostinger-deploy` pret a uploader.

Structure creee :

```text
hostinger-deploy/
  laravel_app/   <- tout le projet Laravel
  public_html/   <- contenu public a mettre dans le web root Hostinger
```

Etapes :

1. Lance `powershell -ExecutionPolicy Bypass -File .\prepare-hostinger.ps1`
2. Uploade `hostinger-deploy/laravel_app` a la racine de ton hebergement
3. Uploade le contenu de `hostinger-deploy/public_html` dans `public_html`
4. Dans Hostinger, cree la base MySQL depuis hPanel
5. Importe le fichier [hostinger-database.sql](C:/laragon/www/taxidue_standalone/hostinger-database.sql) dans phpMyAdmin
6. Copie `laravel_app/.env.hostinger.example` en `.env` puis remplace les valeurs MySQL et mail
7. Assure-toi que `storage` et `bootstrap/cache` sont accessibles en ecriture

Important :

- Sur Hostinger mutualise, `CREATE DATABASE` via SQL est souvent bloque. Cree la base et l'utilisateur dans hPanel, puis importe seulement les tables.
- Le fichier `public_html/index.php` est deja adapte pour charger Laravel depuis `../laravel_app`.
- Mets `APP_DEBUG=false` en production.
