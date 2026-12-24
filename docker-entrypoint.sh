#!/usr/bin/env bash
# Point d'entrée conteneur : migrations + caches Laravel puis Apache.
set -u
cd /var/www/html/backend

chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true

artisan_as_www() {
    su -s /bin/sh www-data -c "cd /var/www/html/backend && php artisan $1"
}

# Migrations avec retry : la base de données peut démarrer en même temps.
MIGRATED=0
for i in $(seq 1 20); do
    if artisan_as_www "migrate --force"; then
        MIGRATED=1
        break
    fi
    echo "[entrypoint] Migration tentative $i/20 — attente de la base de données..."
    sleep 5
done
[ "$MIGRATED" = "1" ] || echo "[entrypoint] ATTENTION : migrations non appliquées, vérifiez DB_*"

# storage:link en root : www-data ne peut pas écrire dans public/
php artisan storage:link || true

# Force clear view cache as root first
rm -rf storage/framework/views/*.php || true
php artisan view:clear || true

# Clear as www-data
artisan_as_www "view:clear" || true
artisan_as_www "config:cache" || true
artisan_as_www "route:cache" || true
artisan_as_www "view:cache" || true

exec apache2-foreground
