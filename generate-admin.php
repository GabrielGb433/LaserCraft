<?php

// Script para gerar arquivos do admin panel
chdir('C:/laragon/www/lasercraft');

$commands = [
    'migrate' => 'php artisan migrate',
    'middleware' => 'php artisan make:middleware AdminMiddleware',
    'policy_category' => 'php artisan make:policy CategoryPolicy --model=Category',
    'policy_product' => 'php artisan make:policy ProductPolicy --model=Product',
    'controller_dashboard' => 'php artisan make:controller Admin/AdminDashboardController',
    'controller_category' => 'php artisan make:controller Admin/CategoryController --resource --model=Category',
    'controller_product' => 'php artisan make:controller Admin/ProductController --resource --model=Product',
    'request_store_category' => 'php artisan make:request StoreCategoryRequest',
    'request_update_category' => 'php artisan make:request UpdateCategoryRequest',
    'request_store_product' => 'php artisan make:request StoreProductRequest',
    'request_update_product' => 'php artisan make:request UpdateProductRequest',
];

foreach ($commands as $name => $cmd) {
    echo "Executando: $cmd\n";
    exec($cmd . ' 2>&1', $output, $return_var);
    echo implode("\n", $output) . "\n";
    echo "---\n";
}

echo "Concluído!\n";
