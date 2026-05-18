╔════════════════════════════════════════════════════════════════════════════════╗
║                 SETUP DO ADMIN PANEL - LASERCRAFT                            ║
║                                                                                ║
║  Status: ✓ Pronto para instalação                                             ║
╚════════════════════════════════════════════════════════════════════════════════╝

📋 ARQUIVOS PREPARADOS PARA O SETUP:
═══════════════════════════════════════════════════════════════════════════════

1. ✓ public/setup-admin.php
   → Script de setup via navegador web
   → Acesse: http://localhost/setup-admin.php

2. ✓ auto-setup.php
   → Script de setup via CLI
   → Execute: php auto-setup.php

3. ✓ RUN-SETUP.bat
   → Executa o auto-setup.php
   → Duplo clique para executar

4. ✓ Views Blade Preparadas
   → admin_layout_app.blade.php
   → admin_dashboard.blade.php
   → admin_categories_*.blade.php (3 arquivos)
   → admin_products_*.blade.php (3 arquivos)

5. ✓ Script para Mover Views
   → MOVE-VIEWS.bat
   → Move automaticamente os arquivos para os locais corretos

═══════════════════════════════════════════════════════════════════════════════

🚀 COMO INSTALAR - PASSO A PASSO:
═══════════════════════════════════════════════════════════════════════════════

PASSO 1: Executar o Setup
────────────────────────────────────────────────────────────────────────────────
Escolha uma das opções:

  Opção A: Via Navegador (RECOMENDADO)
  ─────────────────────────────────────
  1. Abra seu navegador
  2. Acesse: http://localhost/setup-admin.php
  3. Aguarde a conclusão
  
  Opção B: Via Linha de Comando
  ──────────────────────────────
  1. Abra o terminal/prompt
  2. Navegue até: C:\laragon\www\lasercraft
  3. Execute: php auto-setup.php
  
  Opção C: Duplo Clique
  ────────────────────
  1. Abra o Windows Explorer
  2. Navegue até: C:\laragon\www\lasercraft
  3. Duplo clique em: RUN-SETUP.bat
  4. Aguarde a conclusão

─ O que será criado:
  • Estrutura de diretórios (app/, resources/views/)
  • AdminMiddleware.php
  • CategoryPolicy.php e ProductPolicy.php
  • Controllers: AdminDashboardController, CategoryController, ProductController
  • Requests: StoreCategoryRequest, UpdateCategoryRequest, etc.
  • Migration executada


PASSO 2: Mover as Views para os Locais Corretos
────────────────────────────────────────────────────────────────────────────────
Execute o script MOVE-VIEWS.bat:

  1. Duplo clique em: MOVE-VIEWS.bat
  2. Aguarde a conclusão
  
  Ou mova manualmente:
  • admin_layout_app.blade.php → resources/views/admin/layouts/app.blade.php
  • admin_dashboard.blade.php → resources/views/admin/dashboard.blade.php
  • admin_categories_*.blade.php → resources/views/admin/categories/
  • admin_products_*.blade.php → resources/views/admin/products/


PASSO 3: Configurar as Rotas
────────────────────────────────────────────────────────────────────────────────
Abra: routes/web.php

Adicione ao final do arquivo:

```php
// Rotas do Painel Administrativo
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/', [App\Http\Controllers\Admin\AdminDashboardController::class, 'index'])
        ->name('dashboard');
    
    // Categorias
    Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);
    
    // Produtos
    Route::resource('products', App\Http\Controllers\Admin\ProductController::class);
});
```


PASSO 4: Registrar o Middleware
────────────────────────────────────────────────────────────────────────────────
Abra: app/Http/Kernel.php

Encontre: protected $routeMiddleware = [

Adicione:
  'admin' => \App\Http\Middleware\AdminMiddleware::class,


PASSO 5: Criar Usuário Admin
────────────────────────────────────────────────────────────────────────────────
Execute no terminal:

  php artisan tinker
  >>> $user = User::first(); // ou User::find(1);
  >>> $user->is_admin = 1;
  >>> $user->save();
  >>> exit


PASSO 6: Testar o Setup
────────────────────────────────────────────────────────────────────────────────
1. Acesse: http://localhost/login
2. Faça login com suas credenciais
3. Acesse: http://localhost/admin
4. Se for admin, você verá o painel. Se não, receberá erro 403


═══════════════════════════════════════════════════════════════════════════════

📁 ESTRUTURA FINAL ESPERADA:
═══════════════════════════════════════════════════════════════════════════════

app/
├── Http/
│   ├── Middleware/
│   │   └── AdminMiddleware.php
│   ├── Controllers/
│   │   └── Admin/
│   │       ├── AdminDashboardController.php
│   │       ├── CategoryController.php
│   │       └── ProductController.php
│   └── Requests/
│       ├── StoreCategoryRequest.php
│       ├── UpdateCategoryRequest.php
│       ├── StoreProductRequest.php
│       └── UpdateProductRequest.php
├── Policies/
│   ├── CategoryPolicy.php
│   └── ProductPolicy.php
└── Models/
    ├── Category.php (existente)
    └── Product.php (existente)

resources/views/
└── admin/
    ├── layouts/
    │   └── app.blade.php
    ├── dashboard.blade.php
    ├── categories/
    │   ├── index.blade.php
    │   ├── create.blade.php
    │   └── edit.blade.php
    └── products/
        ├── index.blade.php
        ├── create.blade.php
        └── edit.blade.php


═══════════════════════════════════════════════════════════════════════════════

⚠️  IMPORTANTE:
═══════════════════════════════════════════════════════════════════════════════

✓ Todos os arquivos foram preparados
✓ Scripts de setup criados
✓ Views Blade criadas

⚠️ AINDA FALTA:

1. [ ] Executar o setup (PASSO 1)
2. [ ] Mover as views (PASSO 2)
3. [ ] Configurar as rotas em routes/web.php (PASSO 3)
4. [ ] Registrar o middleware em app/Http/Kernel.php (PASSO 4)
5. [ ] Criar usuário admin via tinker (PASSO 5)
6. [ ] Testar o acesso ao painel (PASSO 6)

═══════════════════════════════════════════════════════════════════════════════

📚 DOCUMENTAÇÃO ÚTIL:
═══════════════════════════════════════════════════════════════════════════════

Consulte estes arquivos para mais informações:

• ADMIN-SETUP-README.md
  → Visão geral do processo de setup

• COMPLETE-INSTALLATION.md
  → Guia detalhado passo a passo

• ROUTES-SETUP.md
  → Configuração específica de rotas

• MOVE-VIEWS.bat
  → Script para mover automaticamente as views

═══════════════════════════════════════════════════════════════════════════════

✅ PRÓXIMO PASSO:
═══════════════════════════════════════════════════════════════════════════════

EXECUTE O SETUP AGORA!

Opção recomendada: Abra http://localhost/setup-admin.php no navegador

═══════════════════════════════════════════════════════════════════════════════
