@echo off
REM ===== SETUP COMPLETO DO ADMIN PANEL =====

REM Defina as variáveis
setlocal enabledelayedexpansion
set "PHP=C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe"
set "PROJ=C:\laragon\www\lasercraft"

echo.
echo ===== CRIANDO ESTRUTURA DE DIRETÓRIOS =====
echo.

cd /d "%PROJ%"

REM Criar diretórios necessários
echo Criando app\Http\Middleware...
mkdir app\Http\Middleware 2>NUL

echo Criando app\Policies...
mkdir app\Policies 2>NUL

echo Criando app\Http\Controllers\Admin...
mkdir app\Http\Controllers\Admin 2>NUL

echo Criando app\Http\Requests...
mkdir app\Http\Requests 2>NUL

echo Criando resources\views\admin...
mkdir resources\views\admin\layouts 2>NUL
mkdir resources\views\admin\categories 2>NUL
mkdir resources\views\admin\products 2>NUL

echo.
echo ===== EXECUTANDO MIGRATIONS E ARTISAN COMMANDS =====
echo.

REM Migration
echo [1/12] Executando migration...
"%PHP%" artisan migrate --force
if %ERRORLEVEL% NEQ 0 echo ERRO na migration!

REM Middleware
echo [2/12] Gerando AdminMiddleware...
"%PHP%" artisan make:middleware AdminMiddleware
if %ERRORLEVEL% NEQ 0 echo ERRO ao gerar middleware!

REM Policies
echo [3/12] Gerando CategoryPolicy...
"%PHP%" artisan make:policy CategoryPolicy --model=Category
if %ERRORLEVEL% NEQ 0 echo ERRO ao gerar CategoryPolicy!

echo [4/12] Gerando ProductPolicy...
"%PHP%" artisan make:policy ProductPolicy --model=Product
if %ERRORLEVEL% NEQ 0 echo ERRO ao gerar ProductPolicy!

REM Controllers
echo [5/12] Gerando AdminDashboardController...
"%PHP%" artisan make:controller Admin/AdminDashboardController
if %ERRORLEVEL% NEQ 0 echo ERRO ao gerar AdminDashboardController!

echo [6/12] Gerando CategoryController...
"%PHP%" artisan make:controller Admin/CategoryController --resource --model=Category
if %ERRORLEVEL% NEQ 0 echo ERRO ao gerar CategoryController!

echo [7/12] Gerando ProductController...
"%PHP%" artisan make:controller Admin/ProductController --resource --model=Product
if %ERRORLEVEL% NEQ 0 echo ERRO ao gerar ProductController!

REM Requests
echo [8/12] Gerando StoreCategoryRequest...
"%PHP%" artisan make:request StoreCategoryRequest
if %ERRORLEVEL% NEQ 0 echo ERRO ao gerar StoreCategoryRequest!

echo [9/12] Gerando UpdateCategoryRequest...
"%PHP%" artisan make:request UpdateCategoryRequest
if %ERRORLEVEL% NEQ 0 echo ERRO ao gerar UpdateCategoryRequest!

echo [10/12] Gerando StoreProductRequest...
"%PHP%" artisan make:request StoreProductRequest
if %ERRORLEVEL% NEQ 0 echo ERRO ao gerar StoreProductRequest!

echo [11/12] Gerando UpdateProductRequest...
"%PHP%" artisan make:request UpdateProductRequest
if %ERRORLEVEL% NEQ 0 echo ERRO ao gerar UpdateProductRequest!

echo.
echo ===== SETUP CONCLUÍDO =====
echo.
pause
endlocal
