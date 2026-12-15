@echo off
setlocal
cd /d "%~dp0"
set "HERBAL_PHP=php"
where php >nul 2>nul
if errorlevel 1 if exist "C:\xampp\php\php.exe" set "HERBAL_PHP=C:\xampp\php\php.exe"
"%HERBAL_PHP%" -r "exit(PHP_VERSION_ID >= 80200 && extension_loaded('pdo_sqlite') && extension_loaded('fileinfo') ? 0 : 1);"
if errorlevel 1 (
  echo PHP 8.2 or newer with pdo_sqlite and fileinfo is required.
  pause
  exit /b 1
)
if not exist .build mkdir .build
"%HERBAL_PHP%" checks\export.php > .build\path.txt
if errorlevel 1 goto fail
set /p "PUBLIC_ROOT="<.build\path.txt
if not defined PUBLIC_ROOT goto fail
if not exist private\preview.sqlite (
  "%HERBAL_PHP%" checks\prepare.php > checks\login.local
  if errorlevel 1 goto fail
)
type checks\login.local
if errorlevel 1 goto fail
echo Open http://127.0.0.1:18564/login.php    Stop: Ctrl+C
"%HERBAL_PHP%" -d "session.save_path=%CD%\sessions" -S 127.0.0.1:18564 -t "%PUBLIC_ROOT%" "%CD%\checks\router.php"
exit /b %errorlevel%
:fail
echo Could not open this private preview. Clone the repository in a fresh folder.
pause
exit /b 1
