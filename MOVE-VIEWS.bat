@echo off
REM Script para mover arquivos de views para os locais corretos

setlocal enabledelayedexpansion
color 0F
title Mover Views - LaserCraft Admin Panel

echo.
echo ╔════════════════════════════════════════════════════════════╗
echo ║           MOVER VIEWS PARA LOCAIS CORRETOS                ║
echo ║                                                            ║
echo ║  Este script irá mover os arquivos de view para:          ║
echo ║  resources/views/admin/                                   ║
echo ╚════════════════════════════════════════════════════════════╝
echo.

set "PROJECT=C:\laragon\www\lasercraft"
cd /d "%PROJECT%"

REM Criar diretórios se não existirem
echo [1/2] Criando diretórios...
mkdir resources\views\admin\layouts 2>nul
mkdir resources\views\admin\categories 2>nul
mkdir resources\views\admin\products 2>nul
echo ✓ Diretórios criados
echo.

REM Mover arquivos
echo [2/2] Movendo arquivos de view...
echo.

set count=0

if exist "admin_layout_app.blade.php" (
    move "admin_layout_app.blade.php" "resources\views\admin\layouts\app.blade.php" >nul 2>&1
    if !ERRORLEVEL! equ 0 (
        echo ✓ app.blade.php
        set /a count+=1
    ) else (
        echo ✗ Erro ao mover app.blade.php
    )
)

if exist "admin_dashboard.blade.php" (
    move "admin_dashboard.blade.php" "resources\views\admin\dashboard.blade.php" >nul 2>&1
    if !ERRORLEVEL! equ 0 (
        echo ✓ dashboard.blade.php
        set /a count+=1
    ) else (
        echo ✗ Erro ao mover dashboard.blade.php
    )
)

if exist "admin_categories_index.blade.php" (
    move "admin_categories_index.blade.php" "resources\views\admin\categories\index.blade.php" >nul 2>&1
    if !ERRORLEVEL! equ 0 (
        echo ✓ categories/index.blade.php
        set /a count+=1
    ) else (
        echo ✗ Erro ao mover categories/index.blade.php
    )
)

if exist "admin_categories_create.blade.php" (
    move "admin_categories_create.blade.php" "resources\views\admin\categories\create.blade.php" >nul 2>&1
    if !ERRORLEVEL! equ 0 (
        echo ✓ categories/create.blade.php
        set /a count+=1
    ) else (
        echo ✗ Erro ao mover categories/create.blade.php
    )
)

if exist "admin_categories_edit.blade.php" (
    move "admin_categories_edit.blade.php" "resources\views\admin\categories\edit.blade.php" >nul 2>&1
    if !ERRORLEVEL! equ 0 (
        echo ✓ categories/edit.blade.php
        set /a count+=1
    ) else (
        echo ✗ Erro ao mover categories/edit.blade.php
    )
)

if exist "admin_products_index.blade.php" (
    move "admin_products_index.blade.php" "resources\views\admin\products\index.blade.php" >nul 2>&1
    if !ERRORLEVEL! equ 0 (
        echo ✓ products/index.blade.php
        set /a count+=1
    ) else (
        echo ✗ Erro ao mover products/index.blade.php
    )
)

if exist "admin_products_create.blade.php" (
    move "admin_products_create.blade.php" "resources\views\admin\products\create.blade.php" >nul 2>&1
    if !ERRORLEVEL! equ 0 (
        echo ✓ products/create.blade.php
        set /a count+=1
    ) else (
        echo ✗ Erro ao mover products/create.blade.php
    )
)

if exist "admin_products_edit.blade.php" (
    move "admin_products_edit.blade.php" "resources\views\admin\products\edit.blade.php" >nul 2>&1
    if !ERRORLEVEL! equ 0 (
        echo ✓ products/edit.blade.php
        set /a count+=1
    ) else (
        echo ✗ Erro ao mover products/edit.blade.php
    )
)

echo.
echo ═══════════════════════════════════════════════════════════

if !count! equ 8 (
    echo [✓] Todos os 8 arquivos foram movidos com sucesso!
) else (
    echo [!] %count% de 8 arquivos foram movidos
    echo    Alguns arquivos podem não ter sido encontrados
)

echo.
echo Pressione qualquer tecla para sair...
pause >nul

endlocal
