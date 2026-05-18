@echo off
cd /d C:\laragon\www\lasercraft

echo ===== Executando Migration =====
php artisan migrate

echo.
echo ===== Gerando Middleware =====
php artisan make:middleware AdminMiddleware

echo.
echo ===== Gerando Policies =====
php artisan make:policy CategoryPolicy --model=Category
php artisan make:policy ProductPolicy --model=Product

echo.
echo ===== Gerando Controllers =====
php artisan make:controller Admin/AdminDashboardController
php artisan make:controller Admin/CategoryController --resource --model=Category
php artisan make:controller Admin/ProductController --resource --model=Product

echo.
echo ===== Gerando Requests =====
php artisan make:request StoreCategoryRequest
php artisan make:request UpdateCategoryRequest
php artisan make:request StoreProductRequest
php artisan make:request UpdateProductRequest

echo.
echo ===== Concluido =====
pause
