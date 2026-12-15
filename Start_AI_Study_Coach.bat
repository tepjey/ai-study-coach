@echo off
setlocal EnableDelayedExpansion
title AI Study Coach - One-Click Launcher

set "APP_DIR=%~dp0"
set "APP_URL=http://127.0.0.1:8000"
set "PHP_BIN="
set "MYSQL_BIN="
set "MYSQLD_BIN="
set "MYSQL_DATA="
set "COMPOSER_CMD="

:: 1. Auto-detect PHP (PATH -> Laragon any version -> XAMPP)
for /f "delims=" %%I in ('where php.exe 2^>nul') do (
    if not defined PHP_BIN set "PHP_BIN=%%I"
)
if not defined PHP_BIN if exist "C:\laragon\bin\php" (
    for /d %%D in ("C:\laragon\bin\php\php-*") do (
        if exist "%%D\php.exe" set "PHP_BIN=%%D\php.exe"
    )
)
if not defined PHP_BIN if exist "C:\xampp\php\php.exe" (
    set "PHP_BIN=C:\xampp\php\php.exe"
)

if not defined PHP_BIN (
    echo [ERROR] PHP not found. Please install Laragon ^(https://laragon.org^) or XAMPP ^(https://www.apachefriends.org^) first.
    pause
    exit /b 1
)

:: 2. Auto-detect MySQL client & server (Laragon any version -> XAMPP -> PATH)
if exist "C:\laragon\bin\mysql" (
    for /d %%D in ("C:\laragon\bin\mysql\mysql-*") do (
        if exist "%%D\bin\mysqld.exe" (
            set "MYSQLD_BIN=%%D\bin\mysqld.exe"
            set "MYSQL_BIN=%%D\bin\mysql.exe"
        )
    )
    for /d %%D in ("C:\laragon\data\mysql*") do (
        set "MYSQL_DATA=%%D"
    )
)
if not defined MYSQLD_BIN if exist "C:\xampp\mysql\bin\mysqld.exe" (
    set "MYSQLD_BIN=C:\xampp\mysql\bin\mysqld.exe"
    set "MYSQL_BIN=C:\xampp\mysql\bin\mysql.exe"
    set "MYSQL_DATA=C:\xampp\mysql\data"
)
if not defined MYSQL_BIN (
    for /f "delims=" %%I in ('where mysql.exe 2^>nul') do (
        if not defined MYSQL_BIN set "MYSQL_BIN=%%I"
    )
)

echo Using PHP: %PHP_BIN%

:: 3. Initialize MySQL data dir on fresh Laragon install if needed, then start MySQL
netstat -ano | findstr ":3306 " >nul 2>&1
if errorlevel 1 (
    if defined MYSQLD_BIN (
        if not defined MYSQL_DATA (
            if exist "C:\laragon\bin\mysql" (
                set "MYSQL_DATA=C:\laragon\data\mysql"
                if not exist "!MYSQL_DATA!" mkdir "!MYSQL_DATA!"
                echo Initializing MySQL data directory ^(first-time Laragon setup^)...
                "%MYSQLD_BIN%" --initialize-insecure --datadir="!MYSQL_DATA!"
            )
        )
        echo Starting MySQL...
        if defined MYSQL_DATA (
            start "MySQL - AI Study Coach" /min "%MYSQLD_BIN%" --datadir="!MYSQL_DATA!" --port=3306 --console
        ) else (
            start "MySQL - AI Study Coach" /min "%MYSQLD_BIN%" --port=3306 --console
        )
        echo Waiting for MySQL on port 3306...
        for /L %%W in (1,1,15) do (
            netstat -ano | findstr ":3306 " >nul 2>&1
            if not errorlevel 1 goto :mysql_ready
            timeout /t 1 /nobreak >nul
        )
    ) else (
        echo [WARNING] MySQL is not running on port 3306. Please start MySQL from Laragon or XAMPP Control Panel.
        pause
    )
) else (
    echo MySQL is already running on port 3306.
)
:mysql_ready

:: 4. First-time setup if downloaded from GitHub ZIP (vendor / .env / DB)
pushd "%APP_DIR%"
if not exist "vendor\autoload.php" (
    echo Installing Composer dependencies ^(first-time setup^)...
    where composer >nul 2>&1
    if not errorlevel 1 (
        call composer install --no-interaction
    ) else if exist "C:\laragon\bin\composer\composer.phar" (
        "%PHP_BIN%" "C:\laragon\bin\composer\composer.phar" install --no-interaction
    ) else (
        echo [ERROR] Composer not found and vendor\ is missing. Please run "composer install" in this folder.
        popd
        pause
        exit /b 1
    )
)

if not exist ".env" (
    echo Creating .env file...
    copy ".env.example" ".env" >nul
    "%PHP_BIN%" -r "$e=file_get_contents('.env'); $e=str_replace(['DB_CONNECTION=sqlite','# DB_HOST=127.0.0.1','# DB_PORT=3306','# DB_DATABASE=laravel','# DB_USERNAME=root','# DB_PASSWORD='],['DB_CONNECTION=mysql','DB_HOST=127.0.0.1','DB_PORT=3306','DB_DATABASE=ai_study_coach','DB_USERNAME=root','DB_PASSWORD='],$e); file_put_contents('.env',$e);"
    "%PHP_BIN%" artisan key:generate --no-interaction
)

if defined MYSQL_BIN (
    "%MYSQL_BIN%" -u root -e "CREATE DATABASE IF NOT EXISTS ai_study_coach CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" >nul 2>&1
)

"%PHP_BIN%" artisan migrate --seed --no-interaction
popd

:: 5. Start Laravel server if port 8000 is not already listening
netstat -ano | findstr ":8000 " >nul 2>&1
if errorlevel 1 (
    echo Starting Laravel server at %APP_URL%...
    start "Laravel - AI Study Coach" /min /D "%APP_DIR%" "%PHP_BIN%" artisan serve --host=127.0.0.1 --port=8000
    timeout /t 2 /nobreak >nul
) else (
    echo Laravel server is already running on port 8000.
)

:: 6. Open Google Chrome (fallback to default browser if chrome is not on PATH)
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
