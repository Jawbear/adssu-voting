#!/bin/bash
set -e

# Generate key if not set
if [ -z "$APP_KEY" ]; then
    php artisan key:generate --force
fi

# Wait a moment for services to be ready
sleep 2

# Cache configuration
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

# Run migrations (don't fail if DB not ready)
php artisan migrate --force || echo "Migration skipped - database may not be ready"

# Create storage link
php artisan storage:link 2>/dev/null || true

exec "$@"
