@echo off
REM ===================================================================
REM Laravel Queue Management Commands (Windows)
REM Dùng để quản lý queue trong development trên Windows
REM ===================================================================

setlocal enabledelayedexpansion

if "%1%"=="" goto help
if "%1%"=="start" goto start
if "%1%"=="status" goto status
if "%1%"=="failed" goto failed
if "%1%"=="retry" goto retry
if "%1%"=="forget" goto forget
if "%1%"=="flush" goto flush
if "%1%"=="logs" goto logs
if "%1%"=="stats" goto stats
if "%1%"=="help" goto help
goto help

REM ===== START QUEUE WORKER =====
:start
echo.
echo ====== Starting Queue Worker ======
echo.
php artisan queue:work database --timeout=300 --tries=3 --verbose
pause
exit /b

REM ===== QUEUE STATUS =====
:status
echo.
echo ====== Queue Status ======
echo.
php artisan queue:monitor
pause
exit /b

REM ===== FAILED JOBS =====
:failed
echo.
echo ====== Failed Jobs ======
echo.
php artisan queue:failed
pause
exit /b

REM ===== RETRY JOBS =====
:retry
if "%2%"=="" (
    echo.
    echo ====== Retry All Failed Jobs ======
    echo.
    php artisan queue:retry --all
) else (
    echo.
    echo ====== Retry Job ID: %2% ======
    echo.
    php artisan queue:retry %2%
)
pause
exit /b

REM ===== FORGET JOB =====
:forget
if "%2%"=="" (
    echo.
    echo Error: Please provide job ID
    echo.
    pause
    exit /b 1
)
echo.
echo ====== Forget Job ID: %2% ======
echo.
php artisan queue:forget %2%
pause
exit /b

REM ===== FLUSH QUEUE =====
:flush
echo.
echo ====== Flushing Queue ======
echo.
php artisan queue:flush
echo.
echo [OK] Queue flushed
echo.
pause
exit /b

REM ===== VIEW LOGS =====
:logs
echo.
echo ====== Queue Logs ======
echo.
echo Showing last 50 lines from laravel.log
echo.
powershell -Command "Get-Content storage/logs/laravel.log -Tail 50 -Wait | Select-String -Pattern 'queue|email' -CaseSensitive -Invert"
exit /b

REM ===== STATISTICS =====
:stats
echo.
echo ====== Queue Statistics ======
echo.
php artisan tinker
cls
echo.
echo Paste this into tinker:
echo.
echo DB::table('jobs')->count()
echo DB::table('failed_jobs')->count()
echo App\Models\EmailLog::count()
echo App\Models\EmailLog::sent()->count()
echo App\Models\EmailLog::failed()->count()
echo App\Models\EmailLog::pending()->count()
echo.
pause
exit /b

REM ===== HELP =====
:help
cls
echo.
echo ====== Queue Management Commands (Windows) ======
echo.
echo Usage: queue-helper.bat ^<command^> [args]
echo.
echo Commands:
echo   start                 - Start queue worker
echo   status                - Show queue status
echo   failed                - Show failed jobs
echo   retry ^<id^>            - Retry failed job (or --all for all)
echo   forget ^<id^>           - Forget failed job
echo   flush                 - Flush queue
echo   logs                  - Show queue logs
echo   stats                 - Show statistics
echo   help                  - Show this help
echo.
echo Examples:
echo   queue-helper.bat start
echo   queue-helper.bat status
echo   queue-helper.bat failed
echo   queue-helper.bat retry 1
echo   queue-helper.bat retry --all
echo   queue-helper.bat stats
echo.
pause
exit /b
