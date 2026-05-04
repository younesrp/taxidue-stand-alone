@echo off
echo Restarting Laravel server...
taskkill /F /IM php.exe 2>nul
timeout /t 2 /nobreak >nul
cd c:\laragon\www\taxidue.v2\my-app
start cmd /k "php artisan serve"
echo Server restarted!
echo Visit: http://127.0.0.1:8000/driver/tracker
pause
