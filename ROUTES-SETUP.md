# Configuração das Rotas do Admin Panel

## 📝 Adicione as seguintes rotas em `routes/web.php`:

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

## 🔐 Registre o Middleware em `app/Http/Kernel.php`:

Encontre a seção `protected $routeMiddleware = [` e adicione:

```php
'admin' => \App\Http\Middleware\AdminMiddleware::class,
```

## 📂 Estrutura de Rotas Geradas:

### Categorias
- `GET    /admin/categories`              - Listar categorias (index)
- `GET    /admin/categories/create`       - Formulário criar (create)
- `POST   /admin/categories`              - Salvar categoria (store)
- `GET    /admin/categories/{id}`         - Ver detalhes (show)
- `GET    /admin/categories/{id}/edit`    - Formulário editar (edit)
- `PUT    /admin/categories/{id}`         - Atualizar categoria (update)
- `DELETE /admin/categories/{id}`         - Deletar categoria (destroy)

### Produtos
- `GET    /admin/products`                - Listar produtos (index)
- `GET    /admin/products/create`         - Formulário criar (create)
- `POST   /admin/products`                - Salvar produto (store)
- `GET    /admin/products/{id}`           - Ver detalhes (show)
- `GET    /admin/products/{id}/edit`      - Formulário editar (edit)
- `PUT    /admin/products/{id}`           - Atualizar produto (update)
- `DELETE /admin/products/{id}`           - Deletar produto (destroy)

### Dashboard
- `GET    /admin`                         - Dashboard principal

## 🎯 Próximas Etapas:

1. **Implementar os Controllers**
   - AdminDashboardController
   - CategoryController
   - ProductController

2. **Implementar as Policies**
   - CategoryPolicy
   - ProductPolicy

3. **Criar/Mover as Views**
   - Mova os arquivos `admin_*.blade.php` para seus locais corretos em `resources/views/admin/`

4. **Implementar as Form Requests**
   - StoreCategoryRequest
   - UpdateCategoryRequest
   - StoreProductRequest
   - UpdateProductRequest

5. **Testar o acesso**
   - Defina um usuário como admin (`is_admin = 1`)
   - Teste o acesso ao painel em `/admin`
