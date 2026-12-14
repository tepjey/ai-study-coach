@echo off
setlocal
title AI Study Coach - One-Click Launcher

set "PHP_BIN=C:\laragon\bin\php\php-8.3.37-Win32-vs16-x64\php.exe"
set "MYSQLD_BIN=C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysqld.exe"
set "MYSQL_DATA=C:\laragon\data\mysql-8.4"
set "APP_DIR=%~dp0"
set "APP_URL=http://127.0.0.1:8000"

if not exist "%PHP_BIN%" (
    echo [ERROR] PHP not found at "%PHP_BIN%".
    pause
    exit /b 1
)

if not exist "%APP_DIR%artisan" (
    echo [ERROR] Laravel app not found at "%APP_DIR%".
    pause
    exit /b 1
)

:: 1. Start MySQL if port 3306 is not already listening
netstat -ano | findstr ":3306 " >nul 2>&1
if errorlevel 1 (
    echo Starting MySQL 8.4...
    start "MySQL - AI Study Coach" /min "%MYSQLD_BIN%" --datadir="%MYSQL_DATA%" --port=3306 --console
    timeout /t 3 /nobreak >nul
) else (
    echo MySQL is already running on port 3306.
)

:: 2. Start Laravel server if port 8000 is not already listening
netstat -ano | findstr ":8000 " >nul 2>&1
if errorlevel 1 (
    echo Starting Laravel server at %APP_URL%...
    start "Laravel - AI Study Coach" /min /D "%APP_DIR%" "%PHP_BIN%" artisan serve --host=127.0.0.1 --port=8000
    timeout /t 2 /nobreak >nul
) else (
    echo Laravel server is already running on port 8000.
)

:: 3. Open Google Chrome (fallback to default browser if chrome is not on PATH)
echo Opening %APP_URL% in Google Chrome...
start "" chrome "%APP_URL%" >nul 2>&1
if errorlevel 1 (
    start "" "%APP_URL%"
)

echo.
echo AI Study Coach is ready at %APP_URL%
echo Close the minimized MySQL / Laravel windows when you are done.
timeout /t 3 /nobreak >nul
endlocal
