#!/bin/bash

# Run migrations (skip if DB not ready)
php artisan migrate --force 2>/dev/null || echo "Migration skipped"

# Create storage link
php artisan storage:link 2>/dev/null || true

exec "$@"
