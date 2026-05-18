@echo off
setlocal enabledelayedexpansion

REM Define o PHP path
set PHP_PATH=C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe
set PROJECT_PATH=C:\laragon\www\lasercraft

echo Criando diretórios necessários...
mkdir "!PROJECT_PATH!\app\Http\Middleware" 2>nul
mkdir "!PROJECT_PATH!\app\Policies" 2>nul
mkdir "!PROJECT_PATH!\app\Http\Controllers\Admin" 2>nul
mkdir "!PROJECT_PATH!\app\Http\Requests" 2>nul
mkdir "!PROJECT_PATH!\resources\views\admin\layouts" 2>nul
mkdir "!PROJECT_PATH!\resources\views\admin\categories" 2>nul
mkdir "!PROJECT_PATH!\resources\views\admin\products" 2>nul

echo.
echo Executando commands Artisan...
cd /d "!PROJECT_PATH!"

echo Migrando banco de dados...
"!PHP_PATH!" artisan migrate --force

echo.
echo Gerando Middleware...
"!PHP_PATH!" artisan make:middleware AdminMiddleware

echo.
echo Gerando Policies...
"!PHP_PATH!" artisan make:policy CategoryPolicy --model=Category
"!PHP_PATH!" artisan make:policy ProductPolicy --model=Product

echo.
echo Gerando Controllers...
"!PHP_PATH!" artisan make:controller Admin/AdminDashboardController
"!PHP_PATH!" artisan make:controller Admin/CategoryController --resource --model=Category
"!PHP_PATH!" artisan make:controller Admin/ProductController --resource --model=Product

echo.
echo Gerando Requests...
"!PHP_PATH!" artisan make:request StoreCategoryRequest
"!PHP_PATH!" artisan make:request UpdateCategoryRequest
"!PHP_PATH!" artisan make:request StoreProductRequest
"!PHP_PATH!" artisan make:request UpdateProductRequest

echo.
echo Concluido!
endlocal
