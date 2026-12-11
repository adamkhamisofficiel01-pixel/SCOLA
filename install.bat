@echo off
REM Installation de SCOLA (Windows)
call composer install || exit /b 1
if not exist .env copy .env.example .env
findstr /b "APP_KEY=base64" .env >nul || php artisan key:generate
if not exist database\database.sqlite type nul > database\database.sqlite
php artisan migrate --seed --force || exit /b 1
echo.
echo Installation terminee. Lancez : php artisan serve
echo Puis ouvrez http://localhost:8000  (admin / Admin@12345)
