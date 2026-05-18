# 📦 Guia de Instalação - Admin Panel LaserCraft

## ✅ Status Atual

Você tem os arquivos necessários para o setup. Agora precisa executá-los e mover os arquivos.

## 🚀 Passo 1: Executar o Setup

### Opção A: Via Navegador (RECOMENDADO)
```
1. Abra seu navegador
2. Acesse: http://localhost/setup-admin.php
3. Aguarde a conclusão do setup
```

### Opção B: Via Linha de Comando
```bash
cd C:\laragon\www\lasercraft
php auto-setup.php
```

### Opção C: Duplo clique em RUN-SETUP.bat
```
1. Abra o explorador de arquivos
2. Navegue até C:\laragon\www\lasercraft
3. Clique duas vezes em RUN-SETUP.bat
4. Aguarde a conclusão
```

## 📁 Passo 2: Mover os Arquivos das Views

Após executar o setup, você terá os seguintes arquivos na raiz do projeto:

```
admin_layout_app.blade.php
admin_dashboard.blade.php
admin_categories_index.blade.php
admin_categories_create.blade.php
admin_categories_edit.blade.php
admin_products_index.blade.php
admin_products_create.blade.php
admin_products_edit.blade.php
```

Mova-os para os seguintes locais:

```
admin_layout_app.blade.php               → resources/views/admin/layouts/app.blade.php
admin_dashboard.blade.php                → resources/views/admin/dashboard.blade.php
admin_categories_index.blade.php         → resources/views/admin/categories/index.blade.php
admin_categories_create.blade.php        → resources/views/admin/categories/create.blade.php
admin_categories_edit.blade.php          → resources/views/admin/categories/edit.blade.php
admin_products_index.blade.php           → resources/views/admin/products/index.blade.php
admin_products_create.blade.php          → resources/views/admin/products/create.blade.php
admin_products_edit.blade.php            → resources/views/admin/products/edit.blade.php
```

### Opção 1: Mover Manualmente
1. Abra o explorador de arquivos
2. Navegue até a raiz do projeto
3. Copie cada arquivo e cole no diretório correto

### Opção 2: Usar Script Batch
Criaremos um script para mover automaticamente os arquivos.

## 🔧 Passo 3: Configurar as Rotas

Abra o arquivo `routes/web.php` e adicione no final:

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

## 🔐 Passo 4: Registrar o Middleware

Abra o arquivo `app/Http/Kernel.php` e encontre `protected $routeMiddleware = [`.

Adicione a linha:

```php
'admin' => \App\Http\Middleware\AdminMiddleware::class,
```

Ficará assim:

```php
protected $routeMiddleware = [
    // ... outras rotas middleware ...
    'admin' => \App\Http\Middleware\AdminMiddleware::class,
];
```

## 💾 Passo 5: Atualizar o Modelo User

Abra o arquivo `app/Models/User.php` e adicione o atributo fillable:

```php
protected $fillable = [
    'name',
    'email',
    'password',
    'is_admin',  // Adicione esta linha
];
```

Ou use:

```php
protected $guarded = ['id']; // Protege contra atribuição em massa
```

## ✍️ Passo 6: Implementar os Controllers

Você agora tem os stubs dos controllers gerados. Implemente os métodos:

### AdminDashboardController
```php
public function index()
{
    $productsCount = Product::count();
    $categoriesCount = Category::count();
    $usersCount = User::count();
    
    return view('admin.dashboard', compact('productsCount', 'categoriesCount', 'usersCount'));
}
```

### CategoryController e ProductController
Os stubs já foram gerados. Implemente os métodos CRUD necessários.

## 🛡️ Passo 7: Configurar as Policies

Registre as policies em `app/Providers/AuthServiceProvider.php`:

```php
use App\Models\Category;
use App\Models\Product;
use App\Policies\CategoryPolicy;
use App\Policies\ProductPolicy;

protected $policies = [
    Category::class => CategoryPolicy::class,
    Product::class => ProductPolicy::class,
];
```

## 🧪 Passo 8: Testar o Setup

1. **Criar um usuário admin:**
   ```bash
   php artisan tinker
   >>> $user = User::first();
   >>> $user->is_admin = 1;
   >>> $user->save();
   ```

2. **Acessar o painel:**
   - Acesse: http://localhost/admin
   - Você deverá estar logado
   - Se `is_admin = 1`, o middleware deixará passar

## 📚 Arquivos Criados Automaticamente

Durante o setup, você receberá:

```
✓ app/Http/Middleware/AdminMiddleware.php
✓ app/Policies/CategoryPolicy.php
✓ app/Policies/ProductPolicy.php
✓ app/Http/Controllers/Admin/AdminDashboardController.php
✓ app/Http/Controllers/Admin/CategoryController.php
✓ app/Http/Controllers/Admin/ProductController.php
✓ app/Http/Requests/StoreCategoryRequest.php
✓ app/Http/Requests/UpdateCategoryRequest.php
✓ app/Http/Requests/StoreProductRequest.php
✓ app/Http/Requests/UpdateProductRequest.php
```

## ⚠️ Troubleshooting

### Erro: "Classe não encontrada"
- Execute `composer dump-autoload`

### Erro: "Rota não encontrada"
- Certifique-se de ter adicionado as rotas em `routes/web.php`
- Limpe o cache: `php artisan route:clear`

### Erro: "Unauthorized access"
- Certifique-se de que `is_admin = 1` no usuário
- Execute `php artisan tinker` para verificar

## 🎉 Próximos Passos

1. Implemente a lógica dos controllers
2. Customize as views conforme necessário
3. Adicione mais funcionalidades (relatórios, exportações, etc.)
4. Teste a aplicação completamente

---

## 📞 Suporte

Se encontrar problemas:

1. Verifique os arquivos de log: `storage/logs/laravel.log`
2. Use `php artisan tinker` para debug
3. Limpe o cache: `php artisan cache:clear`
4. Migre novamente: `php artisan migrate:refresh --seed`

Boa sorte! 🚀
