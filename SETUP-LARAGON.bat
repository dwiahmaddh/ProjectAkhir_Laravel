@echo off
cd /d "%~dp0"
where php >nul 2>&1 || (echo Jalankan dari terminal Laragon yang memiliki PHP di PATH. & pause & exit /b 1)
if not exist .env copy .env.example .env
if not exist database\database.sqlite type nul > database\database.sqlite
if not exist vendor\autoload.php call composer install || goto fail
php artisan config:clear || goto fail
php artisan migrate || goto fail
php artisan optimize:clear || goto fail
php artisan db:seed || goto fail
if not exist public\storage php artisan storage:link || goto fail
echo Setup selesai. Buka http://127.0.0.1:8000
php artisan serve
exit /b 0
:fail
echo Setup gagal. Periksa pesan error di atas.
pause
exit /b 1
