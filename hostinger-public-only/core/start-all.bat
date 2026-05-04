@echo off
echo ========================================
echo DEMARRAGE MYSQL + SERVEUR
echo ========================================
echo.

echo 1. Demarrage MySQL...
net start mysql
timeout /t 2 >nul

echo.
echo 2. Nettoyage cache...
cd c:\laragon\www\taxidue.v2\my-app
php artisan config:clear

echo.
echo 3. Demarrage serveur Laravel...
echo.
echo Serveur demarre sur: http://127.0.0.1:8000
echo.
php artisan serve

pause
