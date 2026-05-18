<?php
/**
 * SETUP COMPLETO DO PAINEL ADMINISTRATIVO
 * Execute com: php C:\laragon\www\lasercraft\auto-setup.php
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

$base = 'C:/laragon/www/lasercraft';
$php = 'C:/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe';

// Mudar para o diretório do projeto
chdir($base);

// Criar diretórios
echo "======== CRIANDO DIRETÓRIOS ========\n";
$dirs = [
    'app/Http/Middleware',
    'app/Policies',
    'app/Http/Controllers/Admin',
    'app/Http/Requests',
    'resources/views/admin/layouts',
    'resources/views/admin/categories',
    'resources/views/admin/products'
];

foreach ($dirs as $dir) {
    $path = $base . '/' . $dir;
    if (!is_dir($path)) {
        @mkdir($path, 0755, true);
        echo "✓ $dir\n";
    } else {
        echo "→ $dir (já existe)\n";
    }
}

echo "\n======== EXECUTANDO ARTISAN ========\n";

// Lista de comandos a executar
$commands = [
    'Migration' => 'migrate --force',
    'AdminMiddleware' => 'make:middleware AdminMiddleware',
    'CategoryPolicy' => 'make:policy CategoryPolicy --model=Category',
    'ProductPolicy' => 'make:policy ProductPolicy --model=Product',
    'AdminDashboardController' => 'make:controller Admin/AdminDashboardController',
    'CategoryController' => 'make:controller Admin/CategoryController --resource --model=Category',
    'ProductController' => 'make:controller Admin/ProductController --resource --model=Product',
    'StoreCategoryRequest' => 'make:request StoreCategoryRequest',
    'UpdateCategoryRequest' => 'make:request UpdateCategoryRequest',
    'StoreProductRequest' => 'make:request StoreProductRequest',
    'UpdateProductRequest' => 'make:request UpdateProductRequest'
];

$count = 1;
foreach ($commands as $name => $cmd) {
    echo "\n[$count/" . count($commands) . "] Executando: $name...\n";
    $fullCmd = "\"$php\" artisan $cmd 2>&1";
    
    $output = shell_exec($fullCmd);
    
    if ($output) {
        foreach (explode("\n", trim($output)) as $line) {
            if (trim($line)) {
                echo "  → $line\n";
            }
        }
    }
    
    $count++;
}

echo "\n======== SUCESSO! ========\n";
echo "Setup do painel administrativo concluído!\n";
echo "\nPróximos passos:\n";
echo "1. Configure as rotas em routes/web.php\n";
echo "2. Implemente os controllers e views\n";
echo "3. Teste o painel admin\n";
?>
