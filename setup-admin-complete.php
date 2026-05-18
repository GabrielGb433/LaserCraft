#!/usr/bin/env php
<?php

// Setup Admin Panel - Complete Installation Script
// Run with: php setup-admin-complete.php

$projectPath = 'C:/laragon/www/lasercraft';
$phpPath = 'C:/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe';

// Criar diretórios
$dirs = [
    'app/Http/Middleware',
    'app/Policies',
    'app/Http/Controllers/Admin',
    'app/Http/Requests',
    'resources/views/admin/layouts',
    'resources/views/admin/categories',
    'resources/views/admin/products'
];

echo "========== CRIANDO ESTRUTURA DE DIRETÓRIOS ==========\n\n";

foreach ($dirs as $dir) {
    $fullPath = $projectPath . '/' . str_replace('\\', '/', $dir);
    if (!is_dir($fullPath)) {
        if (mkdir($fullPath, 0755, true)) {
            echo "✓ Criado: $dir\n";
        } else {
            echo "✗ Erro ao criar: $dir\n";
        }
    } else {
        echo "→ Já existe: $dir\n";
    }
}

echo "\n========== EXECUTANDO COMANDOS ARTISAN ==========\n\n";

chdir($projectPath);

$commands = [
    'migrate' => "$phpPath artisan migrate --force",
    'middleware' => "$phpPath artisan make:middleware AdminMiddleware",
    'policy_category' => "$phpPath artisan make:policy CategoryPolicy --model=Category",
    'policy_product' => "$phpPath artisan make:policy ProductPolicy --model=Product",
    'controller_dashboard' => "$phpPath artisan make:controller Admin/AdminDashboardController",
    'controller_category' => "$phpPath artisan make:controller Admin/CategoryController --resource --model=Category",
    'controller_product' => "$phpPath artisan make:controller Admin/ProductController --resource --model=Product",
    'request_store_category' => "$phpPath artisan make:request StoreCategoryRequest",
    'request_update_category' => "$phpPath artisan make:request UpdateCategoryRequest",
    'request_store_product' => "$phpPath artisan make:request StoreProductRequest",
    'request_update_product' => "$phpPath artisan make:request UpdateProductRequest"
];

foreach ($commands as $name => $cmd) {
    echo "\n→ Executando: $name\n";
    echo "  Comando: $cmd\n";
    
    $output = shell_exec($cmd . ' 2>&1');
    
    if ($output) {
        echo "  Resultado:\n";
        foreach (explode("\n", trim($output)) as $line) {
            if ($line) echo "    $line\n";
        }
    }
}

echo "\n========== SETUP CONCLUÍDO ==========\n";
?>
