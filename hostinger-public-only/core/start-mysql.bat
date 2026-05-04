@echo off
echo ========================================
echo DEMARRAGE MYSQL
echo ========================================
echo.

echo Tentative 1: Service MySQL...
net start mysql
if %errorlevel% == 0 goto success

echo.
echo Tentative 2: Service MySQL80...
net start mysql80
if %errorlevel% == 0 goto success

echo.
echo Tentative 3: Service MariaDB...
net start mariadb
if %errorlevel% == 0 goto success

echo.
echo ERREUR: MySQL n'a pas pu demarrer
echo.
echo SOLUTION:
echo 1. Ouvrez Laragon
echo 2. Cliquez sur "Start All"
echo 3. Attendez que tout soit vert
echo.
goto end

:success
echo.
echo ========================================
echo MySQL demarre avec succes!
echo ========================================
echo.

:end
pause
