@echo off
chcp 65001 >nul
title Serveur Laravel - Gestion Scolaire

:: Ajouter PHP et Composer au PATH pour cette session
set PATH=%PATH%;C:\xampp\php;C:\xampp\mysql\bin;C:\ProgramData\ComposerSetup\bin

:: Aller dans le dossier du projet
cd /d "%~dp0"

echo.
echo ============================================
echo   DEMARRAGE DU SERVEUR LARAVEL
echo   Gestion d'Etablissement Scolaire
echo ============================================
echo.

:: Verifier que vendor existe
if not exist "vendor" (
    echo ERREUR: Le dossier vendor n'existe pas.
    echo Veuillez d'abord double-cliquer sur INSTALLER.bat
    pause
    exit /b 1
)

echo Migration de la base de donnees...
php artisan migrate --force
echo.

echo Nettoyage du cache...
php artisan optimize:clear
echo.

echo ============================================
echo   SERVEUR DEMARRE !
echo   Ouvrir : http://127.0.0.1:8000
echo   Appuyer sur CTRL+C pour arreter
echo ============================================
echo.

:: Ouvrir le navigateur automatiquement apres 3 secondes
start /b cmd /c "timeout /t 3 >nul && start http://127.0.0.1:8000"

php artisan serve
pause
