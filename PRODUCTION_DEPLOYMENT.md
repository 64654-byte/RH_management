# HRFlow - Production Deployment Guide

## Pre-Deployment Checklist

### 1. Database Optimization - COMPLETED ✅

Added indexes to all critical entities for optimized queries:

**User Entity:**
- `idx_user_email` - Email lookups (login, search)
- `idx_user_name` - Name searches

**LeaveRequest Entity:**
- `idx_leave_user` - User's leave requests
- `idx_leave_status` - Status filtering
- `idx_leave_created` - Recent requests sorting
- `idx_leave_start_date` - Date range queries

**PermissionRequest Entity:**
- `idx_permission_user` - User's permission requests
- `idx_permission_status` - Status filtering
- `idx_permission_created` - Recent requests sorting
- `idx_permission_date` - Date queries

**Training Entity:**
- `idx_training_status` - Published/draft filtering
- `idx_training_start_date` - Upcoming trainings
- `idx_training_created` - Recent trainings

**TrainingEnrollment Entity:**
- `idx_enrollment_user` - User's enrollments
- `idx_enrollment_training` - Training participants
- `idx_enrollment_status` - Pending/approved filtering
- `idx_enrollment_created` - Recent enrollments

---

## Production Deployment Commands

### Step 1: Environment Configuration

Create `.env.prod.local` file with production settings:

```bash
# .env.prod.local
APP_ENV=prod
APP_DEBUG=0
APP_SECRET=YOUR_SECURE_RANDOM_SECRET_HERE

# Production Database
DATABASE_URL="mysql://prod_user:SECURE_PASSWORD@localhost:3306/hrflow_prod?serverVersion=8.0.32&charset=utf8mb4"

# Production Mailer (use your SMTP settings)
MAILER_DSN=smtp://smtp.gmail.com:587?encryption=tls&auth_mode=login&username=YOUR_EMAIL&password=YOUR_APP_PASSWORD

# Production URL
DEFAULT_URI=https://your-production-domain.com
```

### Step 2: Install Dependencies (Production Mode)

```bash
# Install only production dependencies (no dev packages)
composer install --no-dev --optimize-autoloader --classmap-authoritative
```

### Step 3: Apply Database Indexes

```bash
# Generate migration for new indexes
php bin/console doctrine:migrations:diff

# Review the migration file in migrations/ folder

# Apply migrations to production database
php bin/console doctrine:migrations:migrate --no-interaction
```

### Step 4: Compile Assets for Production

```bash
# Compile and minify assets
php bin/console asset-map:compile

# Verify assets are compiled
php bin/console cache:pool:clear cache.global_clearer
```

### Step 5: Optimize Production Cache

```bash
# Clear all caches
php bin/console cache:clear --env=prod --no-warmup

# Warmup production cache
php bin/console cache:warmup --env=prod

# Dump optimized .env for maximum speed
composer dump-env prod
```

### Step 6: Set Correct Permissions

```bash
# Linux/Mac
chmod -R 775 var/
chown -R www-data:www-data var/

# Or for specific user
chown -R your-web-user:your-web-group var/
```

### Step 7: Verify Production Setup

```bash
# Check system requirements
php bin/console about

# Verify routes are loaded
php bin/console debug:router

# Check for any deprecations
php bin/console debug:container --deprecations
```

---

## Complete Production Deployment Script

### For Linux/Unix Production Server:

```bash
#!/bin/bash
# deploy-production.sh

echo "🚀 Starting HRFlow Production Deployment..."

# 1. Backup current database
echo "📦 Creating database backup..."
php bin/console doctrine:database:export backup_$(date +%Y%m%d_%H%M%S).sql

# 2. Install production dependencies
echo "📚 Installing dependencies..."
composer install --no-dev --optimize-autoloader --classmap-authoritative --no-interaction

# 3. Clear and warmup cache
echo "🔥 Clearing cache..."
php bin/console cache:clear --env=prod --no-warmup --no-debug
php bin/console cache:warmup --env=prod --no-debug

# 4. Apply database migrations
echo "🗄️ Applying database migrations..."
php bin/console doctrine:migrations:migrate --no-interaction --env=prod

# 5. Compile assets
echo "🎨 Compiling assets..."
php bin/console asset-map:compile --env=prod

# 6. Dump env for production
echo "⚙️ Optimizing environment..."
composer dump-env prod

# 7. Set permissions
echo "🔐 Setting permissions..."
chmod -R 775 var/
chown -R www-data:www-data var/

echo "✅ Deployment completed successfully!"
echo "🌐 Application ready at: $(php bin/console router:match / --env=prod)"
```

### For Windows Production Server:

```powershell
# deploy-production.ps1

Write-Host "🚀 Starting HRFlow Production Deployment..." -ForegroundColor Green

# 1. Install production dependencies
Write-Host "📚 Installing dependencies..." -ForegroundColor Yellow
composer install --no-dev --optimize-autoloader --classmap-authoritative --no-interaction

# 2. Clear and warmup cache
Write-Host "🔥 Clearing cache..." -ForegroundColor Yellow
php bin/console cache:clear --env=prod --no-warmup --no-debug
php bin/console cache:warmup --env=prod --no-debug

# 3. Apply database migrations
Write-Host "🗄️ Applying database migrations..." -ForegroundColor Yellow
php bin/console doctrine:migrations:migrate --no-interaction --env=prod

# 4. Compile assets
Write-Host "🎨 Compiling assets..." -ForegroundColor Yellow
php bin/console asset-map:compile --env=prod

# 5. Dump env for production
Write-Host "⚙️ Optimizing environment..." -ForegroundColor Yellow
composer dump-env prod

Write-Host "✅ Deployment completed successfully!" -ForegroundColor Green
```

---

## Performance Optimization Checklist

### ✅ Completed:
- [x] Database indexes added to all critical tables
- [x] Entity mappings optimized
- [x] Foreign key indexes defined

### 📝 Required for Production:
- [ ] Set `APP_ENV=prod` in `.env.prod.local`
- [ ] Set `APP_DEBUG=0` in `.env.prod.local`
- [ ] Configure production database credentials
- [ ] Configure SMTP/email settings
- [ ] Generate secure `APP_SECRET`
- [ ] Run `composer dump-env prod`
- [ ] Enable OPcache on production server
- [ ] Configure web server (Apache/Nginx) with proper settings
- [ ] Set up HTTPS certificate
- [ ] Configure firewall rules
- [ ] Set up automated backups

---

## Post-Deployment Verification

```bash
# 1. Check application status
php bin/console about --env=prod

# 2. Verify database connection
php bin/console dbal:run-sql "SELECT COUNT(*) FROM user" --env=prod

# 3. Test cache
php bin/console cache:pool:list --env=prod

# 4. Monitor logs
tail -f var/log/prod.log
```

---

## Rollback Procedure

If deployment fails:

```bash
# 1. Restore database backup
php bin/console doctrine:database:import backup_YYYYMMDD_HHMMSS.sql

# 2. Restore previous code
git checkout previous-stable-tag

# 3. Clear cache
php bin/console cache:clear --env=prod

# 4. Reinstall dependencies
composer install --no-dev --optimize-autoloader
```

---

## Security Recommendations

1. **Never commit** `.env.prod.local` to version control
2. Use **environment variables** on the server instead of `.env` files
3. Enable **Symfony Secrets** for sensitive data:
   ```bash
   php bin/console secrets:set DATABASE_URL
   php bin/console secrets:set MAILER_DSN
   ```
4. Set restrictive file permissions (644 for files, 755 for directories)
5. Enable **OPcache** in php.ini for production
6. Use **HTTPS** only
7. Configure **rate limiting** for login attempts
8. Enable **CORS** only for trusted domains
9. Use **prepared statements** (already handled by Doctrine)
10. Regularly update dependencies: `composer update --with-all-dependencies`

---

## Performance Monitoring

Monitor these metrics in production:

- Response times (< 200ms for most pages)
- Database query count per request (< 20 queries ideal)
- Memory usage (< 128MB per request)
- Cache hit ratio (> 90%)
- Error rate (< 0.1%)

Tools:
- Symfony Profiler (disable in production!)
- Blackfire.io for profiling
- New Relic / DataDog for APM
- MySQL slow query log

---

## Support Contacts

- **Application Version**: 1.0.0
- **Symfony Version**: 8.1.0
- **PHP Version**: 8.4.21
- **Database**: MySQL 8.0.32

---

**Last Updated**: 2026-08-04
**Author**: Antigravity
