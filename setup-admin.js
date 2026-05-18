const fs = require('fs');
const path = require('path');
const { execSync } = require('child_process');

const projectPath = 'C:\\laragon\\www\\lasercraft';
const phpPath = 'C:\\laragon\\bin\\php\\php-8.3.30-Win32-vs16-x64\\php.exe';

// Criar diretórios
const dirs = [
  'app\\Http\\Middleware',
  'app\\Policies',
  'app\\Http\\Controllers\\Admin',
  'app\\Http\\Requests',
  'resources\\views\\admin\\layouts',
  'resources\\views\\admin\\categories',
  'resources\\views\\admin\\products'
];

console.log('Criando diretórios...');
dirs.forEach(dir => {
  const fullPath = path.join(projectPath, dir);
  if (!fs.existsSync(fullPath)) {
    fs.mkdirSync(fullPath, { recursive: true });
    console.log(`✓ ${dir}`);
  }
});

// Executar comandos Artisan
console.log('\nExecutando comandos Artisan...');
process.chdir(projectPath);

const commands = [
  `"${phpPath}" artisan migrate --force`,
  `"${phpPath}" artisan make:middleware AdminMiddleware`,
  `"${phpPath}" artisan make:policy CategoryPolicy --model=Category`,
  `"${phpPath}" artisan make:policy ProductPolicy --model=Product`,
  `"${phpPath}" artisan make:controller Admin/AdminDashboardController`,
  `"${phpPath}" artisan make:controller Admin/CategoryController --resource --model=Category`,
  `"${phpPath}" artisan make:controller Admin/ProductController --resource --model=Product`,
  `"${phpPath}" artisan make:request StoreCategoryRequest`,
  `"${phpPath}" artisan make:request UpdateCategoryRequest`,
  `"${phpPath}" artisan make:request StoreProductRequest`,
  `"${phpPath}" artisan make:request UpdateProductRequest`
];

commands.forEach(cmd => {
  try {
    console.log(`Executando: ${cmd}`);
    const result = execSync(cmd, { encoding: 'utf-8' });
    console.log(result);
  } catch (error) {
    console.error(`Erro ao executar: ${cmd}`);
    console.error(error.message);
  }
});

console.log('\n✓ Setup concluído!');
