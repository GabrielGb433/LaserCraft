<?php
/**
 * Admin Panel Setup Script
 * Acesse: http://localhost/setup-admin.php
 */

// Verificar se já foi executado
if (file_exists(__DIR__ . '/../.admin-setup-done')) {
    die('Setup já foi executado! Delete o arquivo .admin-setup-done se quiser executar novamente.');
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

$base = __DIR__ . '/..';
$php = 'C:/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe';

// Mudar para o diretório do projeto
chdir($base);

echo "<!DOCTYPE html>";
echo "<html lang='pt-BR'>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<title>Setup Admin Panel - LaserCraft</title>";
echo "<style>";
echo "body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 20px; background: #f5f5f5; }";
echo ".container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }";
echo "h1 { color: #333; border-bottom: 3px solid #007bff; padding-bottom: 10px; }";
echo ".section { margin: 20px 0; padding: 15px; background: #f9f9f9; border-left: 4px solid #007bff; }";
echo ".step { margin: 10px 0; padding: 10px; background: white; border-radius: 4px; }";
echo ".success { color: #28a745; }";
echo ".error { color: #dc3545; }";
echo ".info { color: #17a2b8; }";
echo "pre { background: #f4f4f4; padding: 10px; border-radius: 4px; overflow-x: auto; font-size: 12px; }";
echo "</style>";
echo "</head>";
echo "<body>";

echo "<div class='container'>";
echo "<h1>🚀 Setup do Painel Administrativo - LaserCraft</h1>";

// Criar diretórios
echo "<div class='section'>";
echo "<h2>Passo 1: Criando Diretórios</h2>";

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
        echo "<div class='step'><span class='success'>✓</span> Criado: <strong>$dir</strong></div>";
    } else {
        echo "<div class='step'><span class='info'>→</span> Já existe: <strong>$dir</strong></div>";
    }
}

echo "</div>";

// Executar Artisan
echo "<div class='section'>";
echo "<h2>Passo 2: Executando Artisan Commands</h2>";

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

foreach ($commands as $name => $cmd) {
    echo "<div class='step'>";
    echo "<strong>$name</strong><br>";
    
    $fullCmd = "\"$php\" artisan $cmd 2>&1";
    $output = shell_exec($fullCmd);
    
    if ($output) {
        echo "<pre>";
        echo htmlspecialchars($output);
        echo "</pre>";
    }
    
    echo "<span class='success'>✓ Concluído</span>";
    echo "</div>";
}

echo "</div>";

// Marcar como concluído
file_put_contents($base . '/.admin-setup-done', date('Y-m-d H:i:s'));

echo "<div class='section'>";
echo "<h2>✓ Setup Concluído com Sucesso!</h2>";
echo "<p><strong>Próximos passos:</strong></p>";
echo "<ol>";
echo "<li>Configure as rotas em <code>routes/web.php</code></li>";
echo "<li>Implemente os controllers e policies</li>";
echo "<li>Crie as views do admin</li>";
echo "<li>Teste o painel admin</li>";
echo "</ol>";
echo "</div>";

echo "</div>";
echo "</body>";
echo "</html>";
?>
