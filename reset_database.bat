@echo off
echo ========================================
echo  RESET DATABASE - TOKO ELEKTRONIK
echo ========================================
echo.
echo PERINGATAN: Ini akan menghapus semua data!
echo.
set /p confirm="Apakah Anda yakin? (y/n): "

if /i "%confirm%"=="y" (
    echo.
    echo Resetting database...
    call php artisan migrate:fresh --seed
    echo.
    echo Database berhasil direset!
) else (
    echo.
    echo Reset dibatalkan.
)

echo.
pause
