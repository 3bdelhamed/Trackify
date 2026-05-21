@echo off
echo Starting PostgreSQL database via Docker...
docker-compose up -d pgsql

set "TMPDIR=%~dp0storage\app\tmp"
set "TMP=%~dp0storage\app\tmp"
set "TEMP=%~dp0storage\app\tmp"
if not exist "%TEMP%" mkdir "%TEMP%"

echo Waiting for database to initialize...
timeout /t 3 /nobreak > NUL

echo Running Migrations...
php artisan migrate

echo Starting Vite Dev Server...
start cmd /k "npm run dev"

echo Starting Laravel Development Server...
php artisan serve
