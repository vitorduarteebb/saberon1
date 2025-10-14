@echo off
echo ========================================
echo    SCRIPT DE PREPARACAO PARA HOSTINGER
echo ========================================
echo.

echo [1/5] Preparando arquivos...
if exist "env-final-upload.txt" (
    copy "env-final-upload.txt" ".env" >nul
    echo ✓ Arquivo .env criado
) else (
    echo ❌ Arquivo env-final-upload.txt não encontrado
    pause
    exit
)

echo.
echo [2/5] Criando pasta de upload...
if not exist "upload-hostinger" mkdir "upload-hostinger"
echo ✓ Pasta upload-hostinger criada

echo.
echo [3/5] Copiando arquivos essenciais...
xcopy "app" "upload-hostinger\app\" /E /I /Q >nul
xcopy "bootstrap" "upload-hostinger\bootstrap\" /E /I /Q >nul
xcopy "config" "upload-hostinger\config\" /E /I /Q >nul
xcopy "database" "upload-hostinger\database\" /E /I /Q >nul
xcopy "public" "upload-hostinger\public\" /E /I /Q >nul
xcopy "resources" "upload-hostinger\resources\" /E /I /Q >nul
xcopy "routes" "upload-hostinger\routes\" /E /I /Q >nul
xcopy "storage" "upload-hostinger\storage\" /E /I /Q >nul
xcopy "vendor" "upload-hostinger\vendor\" /E /I /Q >nul
copy "composer.json" "upload-hostinger\" >nul
copy "composer.lock" "upload-hostinger\" >nul
copy "artisan" "upload-hostinger\" >nul
copy ".env" "upload-hostinger\" >nul
echo ✓ Arquivos copiados

echo.
echo [4/5] Removendo arquivos desnecessários...
if exist "upload-hostinger\storage\logs\*.log" del "upload-hostinger\storage\logs\*.log" >nul
if exist "upload-hostinger\bootstrap\cache\*.php" del "upload-hostinger\bootstrap\cache\*.php" >nul
echo ✓ Arquivos desnecessários removidos

echo.
echo [5/5] Criando arquivo ZIP...
powershell -command "Compress-Archive -Path 'upload-hostinger\*' -DestinationPath 'saberon-hostinger.zip' -Force" >nul
echo ✓ Arquivo saberon-hostinger.zip criado

echo.
echo ========================================
echo           PREPARACAO CONCLUIDA!
echo ========================================
echo.
echo Arquivos prontos para upload:
echo - saberon-hostinger.zip (compactado)
echo - upload-hostinger\ (pasta com arquivos)
echo.
echo DADOS FTP:
echo Host: 46.202.145.200
echo Usuario: u494944867.blueviolet-cheetah-763641.hostingersite.com
echo Senha: Blade1411@20
echo Pasta: public_html
echo.
echo Proximo passo: Fazer upload via FTP
echo.
pause
