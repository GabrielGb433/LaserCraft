@echo off
cd /d C:\laragon\www\lasercraft
php artisan migrate:refresh --seed
pause
