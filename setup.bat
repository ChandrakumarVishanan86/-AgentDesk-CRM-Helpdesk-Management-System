@echo off
setlocal
title AgentDesk setup
set "HERE=%~dp0"
set "APP=%HERE%agentdesk-app"

where php >nul 2>nul
if errorlevel 1 (
  echo PHP was not found. Add your WAMP PHP folder to PATH, for example C:\wamp64\bin\php\php8.3.0
  pause
  exit /b 1
)
where composer >nul 2>nul
if errorlevel 1 (
  echo Composer was not found. Install it from https://getcomposer.org/download/ then run this again.
  pause
  exit /b 1
)
if exist "%APP%" (
  echo The folder agentdesk-app already exists. Rename or delete it, then run this again.
  pause
  exit /b 1
)

echo.
echo Step 1 of 5: making sure the database exists
php "%HERE%create-db.php"
if errorlevel 1 goto fail

echo.
echo Step 2 of 5: creating a fresh Laravel project (a few minutes)
call composer create-project laravel/laravel "%APP%" --no-interaction
if errorlevel 1 goto fail

echo.
echo Step 3 of 5: adding AgentDesk files
xcopy "%HERE%overlay" "%APP%" /E /Y /I /Q >nul
if errorlevel 1 goto fail
copy /Y "%APP%\.env.example" "%APP%\.env" >nul

cd /d "%APP%"

echo.
echo Step 4 of 5: generating the app key
call php artisan key:generate --force
if errorlevel 1 goto fail

echo.
echo Step 5 of 5: creating tables and demo data
call php artisan migrate --seed --force
if errorlevel 1 goto fail

echo.
echo Done. Starting AgentDesk at http://localhost:8000
echo Demo login:  demo@agentdesk.test  /  password
echo Press Ctrl+C in this window to stop it.
echo.
start "" http://localhost:8000
call php artisan serve
exit /b 0

:fail
echo.
echo Setup stopped because of the error above. Fix it, delete the agentdesk-app folder, and run setup.bat again.
pause
exit /b 1
