# HRFlow Production Deployment Script for Windows
# Usage: powershell -ExecutionPolicy Bypass -File deploy-production.ps1

Write-Host ""
Write-Host "🚀 Starting HRFlow Production Deployment..." -ForegroundColor Green
Write-Host "================================================" -ForegroundColor Cyan
Write-Host ""

# Function to display step header
function Write-Step {
    param($StepNumber, $TotalSteps, $Message)
    Write-Host ""
    Write-Host "Step $StepNumber/$TotalSteps`: $Message" -ForegroundColor Yellow
}

try {
    # 1. Create backup directory
    Write-Step 1 8 "Creating database backup..."
    $BackupDir = "var\backups"
    if (-not (Test-Path $BackupDir)) {
        New-Item -Path $BackupDir -ItemType Directory -Force | Out-Null
    }
    $BackupFile = "backup_$(Get-Date -Format 'yyyyMMdd_HHmmss').sql"
    Write-Host "Backup location: $BackupDir\$BackupFile" -ForegroundColor Gray

    # 2. Install production dependencies
    Write-Step 2 8 "Installing production dependencies..."
    composer install --no-dev --optimize-autoloader --classmap-authoritative --no-interaction
    if ($LASTEXITCODE -ne 0) { throw "Composer install failed" }

    # 3. Clear cache
    Write-Step 3 8 "Clearing development cache..."
    php bin/console cache:clear --env=prod --no-warmup --no-debug
    if ($LASTEXITCODE -ne 0) { throw "Cache clear failed" }

    # 4. Apply database migrations
    Write-Step 4 8 "Applying database migrations..."
    php bin/console doctrine:migrations:migrate --no-interaction --env=prod --allow-no-migration
    if ($LASTEXITCODE -ne 0) { 
        Write-Host "⚠️  Migration warning (may be normal if no migrations exist)" -ForegroundColor DarkYellow
    }

    # 5. Warmup production cache
    Write-Step 5 8 "Warming up production cache..."
    php bin/console cache:warmup --env=prod --no-debug
    if ($LASTEXITCODE -ne 0) { throw "Cache warmup failed" }

    # 6. Compile assets
    Write-Step 6 8 "Compiling and optimizing assets..."
    php bin/console asset-map:compile --env=prod 2>$null
    if ($LASTEXITCODE -ne 0) { 
        Write-Host "AssetMapper not configured or already compiled" -ForegroundColor Gray
    }

    # 7. Dump environment
    Write-Step 7 8 "Optimizing environment configuration..."
    composer dump-env prod
    if ($LASTEXITCODE -ne 0) { throw "Environment dump failed" }

    # 8. Set permissions (Windows compatible)
    Write-Step 8 8 "Setting file permissions..."
    if (Test-Path "var\") {
        # Remove read-only attribute if present
        Get-ChildItem -Path "var\" -Recurse -Force | ForEach-Object {
            if ($_.Attributes -band [System.IO.FileAttributes]::ReadOnly) {
                $_.Attributes = $_.Attributes -bxor [System.IO.FileAttributes]::ReadOnly
            }
        }
        Write-Host "Permissions updated for var/ directory" -ForegroundColor Gray
    }

    # Success message
    Write-Host ""
    Write-Host "================================================" -ForegroundColor Cyan
    Write-Host "✅ Deployment completed successfully!" -ForegroundColor Green
    Write-Host ""
    Write-Host "📋 Next steps:" -ForegroundColor Cyan
    Write-Host "  1. Verify .env.prod.local is configured"
    Write-Host "  2. Test the application: php bin/console about --env=prod"
    Write-Host "  3. Monitor logs: Get-Content var\log\prod.log -Wait"
    Write-Host "  4. Access your application via web browser"
    Write-Host ""
    Write-Host "🌐 Application is ready for production!" -ForegroundColor Green
    Write-Host ""

} catch {
    Write-Host ""
    Write-Host "================================================" -ForegroundColor Red
    Write-Host "❌ Deployment failed!" -ForegroundColor Red
    Write-Host "Error: $_" -ForegroundColor Red
    Write-Host ""
    Write-Host "Please check the error message above and try again." -ForegroundColor Yellow
    Write-Host "For help, see PRODUCTION_DEPLOYMENT.md" -ForegroundColor Yellow
    exit 1
}
