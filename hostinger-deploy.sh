#!/usr/bin/env bash
set -e

echo "=============================================="
echo " DEBRUP AUTOMOBILE SOLUTION — Hostinger Deploy"
echo "=============================================="

# 1. Install PHP dependencies (production optimized, no Node.js required)
composer install --no-dev --optimize-autoloader --no-interaction

# 2. Ensure .env exists (copied from production-ready SQLite .env.example)
if [ ! -f .env ]; then
    cp .env.example .env
    echo "[OK] Created .env from .env.example"
fi

# 3. Generate APP_KEY if missing
if ! grep -q "^APP_KEY=base64:" .env; then
    php artisan key:generate --force
    echo "[OK] Generated APP_KEY"
fi

# 4. Create all required writable directories & SQLite database file
mkdir -p database \
    storage/app/public/products \
    storage/app/public/products/videos \
    storage/app/public/categories \
    storage/app/public/banners \
    storage/app/public/gallery \
    storage/app/public/branding \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

touch database/database.sqlite
chmod -R 775 storage bootstrap/cache database

# 5. Run SQLite migrations and initial seed (idempotent — safe to re-run)
php artisan migrate --force
php artisan db:seed --force

# 6. Link public storage (with route fallback if shared hosting restricts symlinks)
php artisan storage:link || true

# 7. Clear & rebuild production caches
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "=============================================="
echo " Deployment Complete! Site is ready."
echo "=============================================="
