@echo off
echo ========================================
echo TAXI DUE - DEMARRAGE RAPIDE
echo ========================================
echo.

echo 1. Demarrage de MySQL dans Laragon...
echo    Assurez-vous que Laragon est lance et MySQL demarre
echo.

echo 2. Creation de la base de donnees...
mysql -u root -e "CREATE DATABASE IF NOT EXISTS taxidue;"
echo    Base de donnees 'taxidue' creee !
echo.

echo 3. Execution des migrations...
php artisan migrate --force
echo    Migrations executees !
echo.

echo 4. Vidage du cache...
php artisan config:clear
php artisan cache:clear
php artisan view:clear
echo    Cache vide !
echo.

echo ========================================
echo INSTALLATION TERMINEE !
echo ========================================
echo.
echo Lancez maintenant : php artisan serve
echo Puis allez sur : http://localhost:8000
echo.
pause
