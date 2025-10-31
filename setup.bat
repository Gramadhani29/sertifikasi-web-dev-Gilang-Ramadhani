@echo off
echo ========================================
echo  SETUP WEB ADMIN TOKO ELEKTRONIK
echo ========================================
echo.

echo [1/5] Installing Composer Dependencies...
call composer install
echo.

echo [2/5] Creating Environment File...
if not exist .env (
    copy .env.example .env
    echo .env file created
) else (
    echo .env file already exists
)
echo.

echo [3/5] Generating Application Key...
call php artisan key:generate
echo.

echo [4/5] Running Migrations and Seeders...
call php artisan migrate:fresh --seed
echo.

echo [5/5] Creating Storage Link...
call php artisan storage:link
echo.

echo ========================================
echo  SETUP COMPLETED SUCCESSFULLY!
echo ========================================
echo.
echo To start the server, run: start_server.bat
echo.
pause
