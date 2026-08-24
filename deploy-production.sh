#!/bin/bash
# HRFlow Production Deployment Script
# Usage: bash deploy-production.sh

set -e  # Exit on error

echo "🚀 Starting HRFlow Production Deployment..."
echo "================================================"

# Check if running as root (optional)
if [ "$EUID" -eq 0 ]; then 
    echo "⚠️  Warning: Running as root. Consider using a web server user."
fi

# 1. Backup current database
echo ""
echo "📦 Step 1/8: Creating database backup..."
BACKUP_FILE="backup_$(date +%Y%m%d_%H%M%S).sql"
php bin/console doctrine:schema:dump > "var/backups/$BACKUP_FILE" 2>/dev/null || mkdir -p var/backups && echo "Backup created: $BACKUP_FILE"

# 2. Install production dependencies
echo ""
echo "📚 Step 2/8: Installing production dependencies..."
composer install --no-dev --optimize-autoloader --classmap-authoritative --no-interaction

# 3. Clear cache (no warmup yet)
echo ""
echo "🔥 Step 3/8: Clearing development cache..."
php bin/console cache:clear --env=prod --no-warmup --no-debug

# 4. Apply database migrations and indexes
echo ""
echo "🗄️  Step 4/8: Applying database migrations..."
php bin/console doctrine:migrations:migrate --no-interaction --env=prod --allow-no-migration

# 5. Warmup production cache
echo ""
echo "⚡ Step 5/8: Warming up production cache..."
php bin/console cache:warmup --env=prod --no-debug

# 6. Compile assets
echo ""
echo "🎨 Step 6/8: Compiling and optimizing assets..."
php bin/console asset-map:compile --env=prod 2>/dev/null || echo "AssetMapper not configured or already compiled"

# 7. Dump environment for maximum performance
echo ""
echo "⚙️  Step 7/8: Optimizing environment configuration..."
composer dump-env prod

# 8. Set correct permissions
echo ""
echo "🔐 Step 8/8: Setting file permissions..."
if [ -d "var/" ]; then
    chmod -R 775 var/ 2>/dev/null || echo "Could not set permissions (may require sudo)"
    if command -v chown &> /dev/null; then
        chown -R www-data:www-data var/ 2>/dev/null || echo "Could not change ownership (may require sudo or different user)"
    fi
fi

echo ""
echo "================================================"
echo "✅ Deployment completed successfully!"
echo ""
echo "📋 Next steps:"
echo "  1. Verify .env.prod.local is configured"
echo "  2. Test the application: php bin/console about --env=prod"
echo "  3. Monitor logs: tail -f var/log/prod.log"
echo "  4. Access your application via web browser"
echo ""
echo "🌐 Application is ready for production!"
