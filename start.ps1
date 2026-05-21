Write-Host "Starting PostgreSQL database via Docker..." -ForegroundColor Green
docker-compose up -d pgsql

$tempPath = Join-Path $PSScriptRoot "storage\app\tmp"
New-Item -ItemType Directory -Force -Path $tempPath | Out-Null
$env:TMPDIR = $tempPath
$env:TMP = $tempPath
$env:TEMP = $tempPath

Write-Host "Waiting for database to initialize..." -ForegroundColor Green
Start-Sleep -Seconds 3

Write-Host "Running Migrations..." -ForegroundColor Green
php artisan migrate

Write-Host "Starting Vite Dev Server in background..." -ForegroundColor Green
Start-Process npm -ArgumentList "run", "dev"

Write-Host "Starting Laravel Development Server..." -ForegroundColor Green
php artisan serve
