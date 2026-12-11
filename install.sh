#!/usr/bin/env bash
# Installation de SCOLA (Linux / macOS / Git Bash)
set -e
composer install
[ -f .env ] || cp .env.example .env
grep -q '^APP_KEY=base64' .env || php artisan key:generate
[ -f database/database.sqlite ] || touch database/database.sqlite
php artisan migrate --seed --force
echo ""
echo "Installation terminée. Lancez :  php artisan serve"
echo "Puis ouvrez http://localhost:8000  (admin / Admin@12345)"
