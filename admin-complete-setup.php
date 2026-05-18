<?php
/**
 * COMPLETE ADMIN PANEL SETUP SCRIPT
 * Execute em: http://localhost/admin-complete-setup.php
 */

set_time_limit(300);
$baseDir = __DIR__;

function ensureDirectory($path) {
    if (!is_dir($path)) {
        mkdir($path, 0755, true);
        return true;
    }
    return false;
}

function createFile($path, $content) {
    $dir = dirname($path);
    ensureDirectory($dir);
    file_put_contents($path, $content);
    return file_exists($path);
}

function fileExists($path) {
    return file_exists($path);
}

echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Setup Admin Panel</title>";
echo "<style>body { font-family: Arial, sans-serif; background: #0f0f0f; color: #e0e0e0; padding: 20px; }";
echo ".success { color: #00ff88; } .error { color: #ff6b6b; } .info { color: #d4af37; } ";
echo "pre { background: #1a1a1a; padding: 15px; border-radius: 5px; overflow-x: auto; }";
echo "</style></head><body>";

$output = [];
$output[] = "<h1>🚀 Setup Painel Administrativo Premium - LaserCraft</h1>";

// Criar diretórios
$output[] = "<h2>📁 Criando estrutura de diretórios...</h2>";

$dirs = [
    'app/Http/Middleware',
    'app/Policies',
    'app/Http/Requests',
    'app/Http/Controllers/Admin',
    'resources/views/admin/layouts',
    'resources/views/admin/categories',
    'resources/views/admin/products',
    'resources/views/admin/components',
];

foreach ($dirs as $dir) {
    $created = ensureDirectory("$baseDir/$dir");
    $status = $created ? '<span class="success">✓ Criado</span>' : '<span class="info">✓ Já existe</span>';
    $output[] = "<p>$dir - $status</p>";
}

// Dados das views
$views = [];

// Layout Base
$views['resources/views/admin/layouts/app.blade.php'] = file_get_contents('https://raw.githubusercontent.com/user/repo/main/views/layouts/app.blade.php') ?: getLayoutBladeContent();

// Dashboard
$views['resources/views/admin/dashboard.blade.php'] = getDashboardContent();

// Categories
$views['resources/views/admin/categories/index.blade.php'] = getCategoriesIndexContent();
$views['resources/views/admin/categories/create.blade.php'] = getCategoriesCreateContent();
$views['resources/views/admin/categories/edit.blade.php'] = getCategoriesEditContent();

// Products
$views['resources/views/admin/products/index.blade.php'] = getProductsIndexContent();
$views['resources/views/admin/products/create.blade.php'] = getProductsCreateContent();
$views['resources/views/admin/products/edit.blade.php'] = getProductsEditContent();

// Criar views
$output[] = "<h2>📄 Criando views Blade...</h2>";
foreach ($views as $path => $content) {
    if (createFile("$baseDir/$path", $content)) {
        $output[] = "<p>$path - <span class='success'>✓ Criado</span></p>";
    }
}

// Criar Controllers
$output[] = "<h2>🎮 Criando Controllers...</h2>";

$controllers = [
    'app/Http/Controllers/Admin/AdminDashboardController.php' => getAdminDashboardController(),
    'app/Http/Controllers/Admin/CategoryController.php' => getCategoryController(),
    'app/Http/Controllers/Admin/ProductController.php' => getProductController(),
];

foreach ($controllers as $path => $content) {
    if (createFile("$baseDir/$path", $content)) {
        $output[] = "<p>$path - <span class='success'>✓ Criado</span></p>";
    }
}

// Criar Middleware
$output[] = "<h2>🔐 Criando Middleware...</h2>";
if (createFile("$baseDir/app/Http/Middleware/AdminMiddleware.php", getAdminMiddleware())) {
    $output[] = "<p>AdminMiddleware - <span class='success'>✓ Criado</span></p>";
}

// Criar Policies
$output[] = "<h2>⚖️ Criando Policies...</h2>";
if (createFile("$baseDir/app/Policies/CategoryPolicy.php", getCategoryPolicy())) {
    $output[] = "<p>CategoryPolicy - <span class='success'>✓ Criado</span></p>";
}
if (createFile("$baseDir/app/Policies/ProductPolicy.php", getProductPolicy())) {
    $output[] = "<p>ProductPolicy - <span class='success'>✓ Criado</span></p>";
}

// Criar Form Requests
$output[] = "<h2>📋 Criando Form Requests...</h2>";

$requests = [
    'app/Http/Requests/StoreCategoryRequest.php' => getStoreCategoryRequest(),
    'app/Http/Requests/UpdateCategoryRequest.php' => getUpdateCategoryRequest(),
    'app/Http/Requests/StoreProductRequest.php' => getStoreProductRequest(),
    'app/Http/Requests/UpdateProductRequest.php' => getUpdateProductRequest(),
];

foreach ($requests as $path => $content) {
    if (createFile("$baseDir/$path", $content)) {
        $output[] = "<p>" . basename($path) . " - <span class='success'>✓ Criado</span></p>";
    }
}

$output[] = "<h2>✅ Setup Concluído!</h2>";
$output[] = "<p class='info'><strong>Próximos passos:</strong></p>";
$output[] = "<pre>
1. Execute as migrations:
   php artisan migrate

2. Configure AuthServiceProvider (app/Providers/AuthServiceProvider.php):
   use App\Models\Category;
   use App\Models\Product;
   use App\Policies\CategoryPolicy;
   use App\Policies\ProductPolicy;

   Gate::policy(Category::class, CategoryPolicy::class);
   Gate::policy(Product::class, ProductPolicy::class);

3. Adicione rotas em routes/web.php:
   Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
       Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
       Route::resource('categories', CategoryController::class);
       Route::resource('products', ProductController::class);
   });

4. Configure bootstrap:
   protected $routeMiddleware = [
       'admin' => \App\Http\Middleware\AdminMiddleware::class,
   ];

5. Crie um usuário admin:
   php artisan tinker
   User::first()->update(['is_admin' => true])
</pre>";

echo implode("\n", $output);
echo "</body></html>";

// ============= CONTENT FUNCTIONS =============

function getLayoutBladeContent() {
    return file_get_contents(__DIR__ . '/setup-admin-layout.html') ?: '<html><body>Error loading layout</body></html>';
}

function getDashboardContent() {
    return '@extends("admin.layouts.app")

@section("title", "Dashboard")

@section("content")
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-chart-line"></i>
        Dashboard
    </h1>
    <p class="page-subtitle">Bem-vindo ao painel administrativo</p>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted">Total de Produtos</p>
                        <h3 style="color: #d4af37;">{{ $stats["total_products"] }}</h3>
                    </div>
                    <i class="fas fa-cube" style="font-size: 40px; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted">Total de Categorias</p>
                        <h3 style="color: #d4af37;">{{ $stats["total_categories"] }}</h3>
                    </div>
                    <i class="fas fa-layer-group" style="font-size: 40px; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted">Produtos Ativos</p>
                        <h3 style="color: #00ff88;">{{ $stats["active_products"] }}</h3>
                    </div>
                    <i class="fas fa-check-circle" style="font-size: 40px; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted">Usuários</p>
                        <h3 style="color: #d4af37;">{{ $stats["total_users"] }}</h3>
                    </div>
                    <i class="fas fa-users" style="font-size: 40px; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-list"></i> Últimos Produtos
            </div>
            <div class="card-body">
                @if($recent_products->count())
                    <div class="table-responsive">
                        <table class="table table-admin">
                            <thead>
                                <tr>
                                    <th>Nome</th>
                                    <th>Categoria</th>
                                    <th>Preço</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recent_products as $product)
                                    <tr>
                                        <td>{{ $product->name }}</td>
                                        <td><span class="badge badge-gold">{{ $product->category->name }}</span></td>
                                        <td>R$ {{ number_format($product->price, 2, ",", ".") }}</td>
                                        <td>
                                            @if($product->active)
                                                <span class="badge badge-active">Ativo</span>
                                            @else
                                                <span class="badge badge-inactive">Inativo</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">Nenhum produto criado</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-layer-group"></i> Categorias
            </div>
            <div class="card-body">
                @if($categories->count())
                    <ul class="list-unstyled">
                        @foreach($categories as $cat)
                            <li class="mb-2">
                                <a href="{{ route("admin.categories.edit", $cat) }}" style="color: #d4af37; text-decoration: none;">
                                    {{ $cat->name }}
                                </a>
                                <span style="color: #999; font-size: 12px;">({{ $cat->products->count() }} produtos)</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted">Nenhuma categoria criada</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection';
}

function getCategoriesIndexContent() {
    return '@extends("admin.layouts.app")

@section("title", "Categorias")

@section("content")
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="page-header flex-grow-1">
        <h1 class="page-title">
            <i class="fas fa-layer-group"></i>
            Gerenciar Categorias
        </h1>
    </div>
    <a href="{{ route("admin.categories.create") }}" class="btn btn-gold">
        <i class="fas fa-plus"></i> Nova Categoria
    </a>
</div>

<div class="card">
    <div class="card-header">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="search" class="form-control" placeholder="Buscar categoria..." value="{{ $search }}">
            <button type="submit" class="btn btn-outline-gold">Buscar</button>
        </form>
    </div>

    <div class="card-body">
        @if($categories->count())
            <div class="table-responsive">
                <table class="table table-admin">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Descrição</th>
                            <th>Produtos</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                            <tr>
                                <td><strong>{{ $category->name }}</strong></td>
                                <td>{{ Str::limit($category->description, 50) }}</td>
                                <td>{{ $category->products->count() }}</td>
                                <td>
                                    @if($category->active)
                                        <span class="badge badge-active">Ativo</span>
                                    @else
                                        <span class="badge badge-inactive">Inativo</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route("admin.categories.edit", $category) }}" class="btn btn-sm btn-outline-gold">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route("admin.categories.destroy", $category) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method("DELETE")
                                        <button type="submit" class="btn btn-sm btn-danger-dark" onclick="return confirm(\"Tem certeza?\")">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $categories->links("pagination::bootstrap-5") }}
            </div>
        @else
            <p class="text-center text-muted">Nenhuma categoria encontrada</p>
        @endif
    </div>
</div>
@endsection';
}

function getCategoriesCreateContent() {
    return '@extends("admin.layouts.app")

@section("title", "Nova Categoria")

@section("content")
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-plus"></i>
        Nova Categoria
    </h1>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route("admin.categories.store") }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Nome da Categoria</label>
                        <input type="text" class="form-control @error("name") is-invalid @enderror" id="name" name="name" value="{{ old("name") }}" required>
                        @error("name")
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Descrição</label>
                        <textarea class="form-control @error("description") is-invalid @enderror" id="description" name="description" rows="4">{{ old("description") }}</textarea>
                        @error("description")
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Imagem da Categoria</label>
                        <input type="file" class="form-control @error("image") is-invalid @enderror" id="image" name="image" accept="image/*">
                        @error("image")
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="order" class="form-label">Ordem</label>
                        <input type="number" class="form-control @error("order") is-invalid @enderror" id="order" name="order" value="{{ old("order", 0) }}" min="0">
                        @error("order")
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="active" name="active" value="1" checked>
                        <label class="form-check-label" for="active">
                            Ativo
                        </label>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-gold">
                            <i class="fas fa-save"></i> Salvar
                        </button>
                        <a href="{{ route("admin.categories.index") }}" class="btn btn-outline-gold">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection';
}

function getCategoriesEditContent() {
    return '@extends("admin.layouts.app")

@section("title", "Editar Categoria")

@section("content")
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-edit"></i>
        Editar Categoria: {{ $category->name }}
    </h1>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route("admin.categories.update", $category) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method("PUT")

                    <div class="mb-3">
                        <label for="name" class="form-label">Nome da Categoria</label>
                        <input type="text" class="form-control @error("name") is-invalid @enderror" id="name" name="name" value="{{ old("name", $category->name) }}" required>
                        @error("name")
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Descrição</label>
                        <textarea class="form-control @error("description") is-invalid @enderror" id="description" name="description" rows="4">{{ old("description", $category->description) }}</textarea>
                        @error("description")
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Imagem da Categoria</label>
                        @if($category->image)
                            <div class="mb-2">
                                <img src="{{ asset("storage/" . $category->image) }}" alt="{{ $category->name }}" style="max-width: 200px; border-radius: 8px;">
                            </div>
                        @endif
                        <input type="file" class="form-control @error("image") is-invalid @enderror" id="image" name="image" accept="image/*">
                        @error("image")
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="order" class="form-label">Ordem</label>
                        <input type="number" class="form-control @error("order") is-invalid @enderror" id="order" name="order" value="{{ old("order", $category->order) }}" min="0">
                        @error("order")
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="active" name="active" value="1" {{ $category->active ? "checked" : "" }}>
                        <label class="form-check-label" for="active">
                            Ativo
                        </label>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-gold">
                            <i class="fas fa-save"></i> Atualizar
                        </button>
                        <a href="{{ route("admin.categories.index") }}" class="btn btn-outline-gold">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection';
}

function getProductsIndexContent() {
    return '@extends("admin.layouts.app")

@section("title", "Produtos")

@section("content")
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="page-header flex-grow-1">
        <h1 class="page-title">
            <i class="fas fa-cube"></i>
            Gerenciar Produtos
        </h1>
    </div>
    <a href="{{ route("admin.products.create") }}" class="btn btn-gold">
        <i class="fas fa-plus"></i> Novo Produto
    </a>
</div>

<div class="card">
    <div class="card-header">
        <form method="GET" class="row g-2">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Buscar produto..." value="{{ $search }}">
            </div>
            <div class="col-md-4">
                <select name="category_id" class="form-select">
                    <option value="">Todas as categorias</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @if($category_id == $cat->id) selected @endif>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-gold w-100">Filtrar</button>
            </div>
        </form>
    </div>

    <div class="card-body">
        @if($products->count())
            <div class="table-responsive">
                <table class="table table-admin">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Categoria</th>
                            <th>Preço</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            <tr>
                                <td><strong>{{ $product->name }}</strong></td>
                                <td><span class="badge badge-gold">{{ $product->category->name }}</span></td>
                                <td>R$ {{ number_format($product->price, 2, ",", ".") }}</td>
                                <td>
                                    @if($product->active)
                                        <span class="badge badge-active">Ativo</span>
                                    @else
                                        <span class="badge badge-inactive">Inativo</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route("admin.products.edit", $product) }}" class="btn btn-sm btn-outline-gold">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route("admin.products.destroy", $product) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method("DELETE")
                                        <button type="submit" class="btn btn-sm btn-danger-dark" onclick="return confirm(\"Tem certeza?\")">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $products->links("pagination::bootstrap-5") }}
            </div>
        @else
            <p class="text-center text-muted">Nenhum produto encontrado</p>
        @endif
    </div>
</div>
@endsection';
}

function getProductsCreateContent() {
    return '@extends("admin.layouts.app")

@section("title", "Novo Produto")

@section("content")
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-plus"></i>
        Novo Produto
    </h1>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route("admin.products.store") }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="category_id" class="form-label">Categoria</label>
                        <select class="form-select @error("category_id") is-invalid @enderror" id="category_id" name="category_id" required>
                            <option value="">Selecione uma categoria</option>
                            @foreach(\App\Models\Category::all() as $cat)
                                <option value="{{ $cat->id }}" @if(old("category_id") == $cat->id) selected @endif>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error("category_id")
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Nome do Produto</label>
                        <input type="text" class="form-control @error("name") is-invalid @enderror" id="name" name="name" value="{{ old("name") }}" required>
                        @error("name")
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="short_description" class="form-label">Descrição Curta</label>
                        <textarea class="form-control @error("short_description") is-invalid @enderror" id="short_description" name="short_description" rows="2">{{ old("short_description") }}</textarea>
                        @error("short_description")
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Descrição Completa</label>
                        <textarea class="form-control @error("description") is-invalid @enderror" id="description" name="description" rows="4">{{ old("description") }}</textarea>
                        @error("description")
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="price" class="form-label">Preço (R$)</label>
                            <input type="number" class="form-control @error("price") is-invalid @enderror" id="price" name="price" value="{{ old("price") }}" step="0.01" min="0" required>
                            @error("price")
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="material" class="form-label">Material</label>
                            <input type="text" class="form-control @error("material") is-invalid @enderror" id="material" name="material" value="{{ old("material") }}">
                            @error("material")
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="width" class="form-label">Largura (cm)</label>
                            <input type="number" class="form-control @error("width") is-invalid @enderror" id="width" name="width" value="{{ old("width") }}" step="0.01" min="0">
                            @error("width")
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="height" class="form-label">Altura (cm)</label>
                            <input type="number" class="form-control @error("height") is-invalid @enderror" id="height" name="height" value="{{ old("height") }}" step="0.01" min="0">
                            @error("height")
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="thickness" class="form-label">Espessura (cm)</label>
                            <input type="number" class="form-control @error("thickness") is-invalid @enderror" id="thickness" name="thickness" value="{{ old("thickness") }}" step="0.01" min="0">
                            @error("thickness")
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="production_days" class="form-label">Dias de Produção</label>
                        <input type="number" class="form-control @error("production_days") is-invalid @enderror" id="production_days" name="production_days" value="{{ old("production_days") }}" min="1">
                        @error("production_days")
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="images" class="form-label">Imagens do Produto</label>
                        <input type="file" class="form-control @error("images.*") is-invalid @enderror" id="images" name="images[]" accept="image/*" multiple>
                        <small class="text-muted">Você pode selecionar múltiplas imagens</small>
                        @error("images.*")
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="is_featured" name="is_featured" value="1">
                            <label class="form-check-label" for="is_featured">
                                Destaque
                            </label>
                        </div>

                        <div class="col-md-6 mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="is_best_seller" name="is_best_seller" value="1">
                            <label class="form-check-label" for="is_best_seller">
                                Best Seller
                            </label>
                        </div>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="active" name="active" value="1" checked>
                        <label class="form-check-label" for="active">
                            Ativo
                        </label>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-gold">
                            <i class="fas fa-save"></i> Salvar
                        </button>
                        <a href="{{ route("admin.products.index") }}" class="btn btn-outline-gold">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection';
}

function getProductsEditContent() {
    return '@extends("admin.layouts.app")

@section("title", "Editar Produto")

@section("content")
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-edit"></i>
        Editar Produto: {{ $product->name }}
    </h1>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route("admin.products.update", $product) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method("PUT")

                    <div class="mb-3">
                        <label for="category_id" class="form-label">Categoria</label>
                        <select class="form-select @error("category_id") is-invalid @enderror" id="category_id" name="category_id" required>
                            @foreach(\App\Models\Category::all() as $cat)
                                <option value="{{ $cat->id }}" @if(old("category_id", $product->category_id) == $cat->id) selected @endif>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error("category_id")
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Nome do Produto</label>
                        <input type="text" class="form-control @error("name") is-invalid @enderror" id="name" name="name" value="{{ old("name", $product->name) }}" required>
                        @error("name")
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="short_description" class="form-label">Descrição Curta</label>
                        <textarea class="form-control @error("short_description") is-invalid @enderror" id="short_description" name="short_description" rows="2">{{ old("short_description", $product->short_description) }}</textarea>
                        @error("short_description")
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Descrição Completa</label>
                        <textarea class="form-control @error("description") is-invalid @enderror" id="description" name="description" rows="4">{{ old("description", $product->description) }}</textarea>
                        @error("description")
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="price" class="form-label">Preço (R$)</label>
                            <input type="number" class="form-control @error("price") is-invalid @enderror" id="price" name="price" value="{{ old("price", $product->price) }}" step="0.01" min="0" required>
                            @error("price")
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="material" class="form-label">Material</label>
                            <input type="text" class="form-control @error("material") is-invalid @enderror" id="material" name="material" value="{{ old("material", $product->material) }}">
                            @error("material")
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="width" class="form-label">Largura (cm)</label>
                            <input type="number" class="form-control @error("width") is-invalid @enderror" id="width" name="width" value="{{ old("width", $product->width) }}" step="0.01" min="0">
                            @error("width")
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="height" class="form-label">Altura (cm)</label>
                            <input type="number" class="form-control @error("height") is-invalid @enderror" id="height" name="height" value="{{ old("height", $product->height) }}" step="0.01" min="0">
                            @error("height")
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="thickness" class="form-label">Espessura (cm)</label>
                            <input type="number" class="form-control @error("thickness") is-invalid @enderror" id="thickness" name="thickness" value="{{ old("thickness", $product->thickness) }}" step="0.01" min="0">
                            @error("thickness")
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="production_days" class="form-label">Dias de Produção</label>
                        <input type="number" class="form-control @error("production_days") is-invalid @enderror" id="production_days" name="production_days" value="{{ old("production_days", $product->production_days) }}" min="1">
                        @error("production_days")
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="images" class="form-label">Adicionar Imagens</label>
                        @if($product->images->count())
                            <div class="mb-3">
                                <p class="small text-muted">Imagens atuais:</p>
                                <div class="row">
                                    @foreach($product->images as $img)
                                        <div class="col-md-4 mb-2">
                                            <img src="{{ asset("storage/" . $img->image) }}" alt="Produto" style="max-width: 100%; border-radius: 8px;">
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        <input type="file" class="form-control @error("images.*") is-invalid @enderror" id="images" name="images[]" accept="image/*" multiple>
                        <small class="text-muted">Selecione para adicionar mais imagens</small>
                        @error("images.*")
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="is_featured" name="is_featured" value="1" @if($product->is_featured) checked @endif>
                            <label class="form-check-label" for="is_featured">
                                Destaque
                            </label>
                        </div>

                        <div class="col-md-6 mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="is_best_seller" name="is_best_seller" value="1" @if($product->is_best_seller) checked @endif>
                            <label class="form-check-label" for="is_best_seller">
                                Best Seller
                            </label>
                        </div>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="active" name="active" value="1" @if($product->active) checked @endif>
                        <label class="form-check-label" for="active">
                            Ativo
                        </label>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-gold">
                            <i class="fas fa-save"></i> Atualizar
                        </button>
                        <a href="{{ route("admin.products.index") }}" class="btn btn-outline-gold">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection';
}

function getAdminMiddleware() {
    return '<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !auth()->user()->is_admin) {
            return redirect("/").with("error", "Acesso não autorizado");
        }

        return $next($request);
    }
}';
}

function getCategoryPolicy() {
    return '<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;

class CategoryPolicy
{
    public function viewAny(User $user): bool {
        return $user->is_admin;
    }

    public function view(User $user, Category $category): bool {
        return $user->is_admin;
    }

    public function create(User $user): bool {
        return $user->is_admin;
    }

    public function update(User $user, Category $category): bool {
        return $user->is_admin;
    }

    public function delete(User $user, Category $category): bool {
        return $user->is_admin;
    }

    public function restore(User $user, Category $category): bool {
        return $user->is_admin;
    }

    public function forceDelete(User $user, Category $category): bool {
        return $user->is_admin;
    }
}';
}

function getProductPolicy() {
    return '<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    public function viewAny(User $user): bool {
        return $user->is_admin;
    }

    public function view(User $user, Product $product): bool {
        return $user->is_admin;
    }

    public function create(User $user): bool {
        return $user->is_admin;
    }

    public function update(User $user, Product $product): bool {
        return $user->is_admin;
    }

    public function delete(User $user, Product $product): bool {
        return $user->is_admin;
    }

    public function restore(User $user, Product $product): bool {
        return $user->is_admin;
    }

    public function forceDelete(User $user, Product $product): bool {
        return $user->is_admin;
    }
}';
}

function getStoreCategoryRequest() {
    return '<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool {
        return auth()->user()?->is_admin ?? false;
    }

    public function rules(): array {
        return [
            "name" => "required|string|max:255|unique:categories",
            "description" => "nullable|string",
            "image" => "nullable|image|mimes:jpeg,png,jpg,gif|max:2048",
            "active" => "boolean",
            "order" => "nullable|integer|min:0",
        ];
    }

    public function messages(): array {
        return [
            "name.required" => "O nome da categoria é obrigatório",
            "name.unique" => "Esta categoria já existe",
            "image.image" => "O arquivo deve ser uma imagem",
            "image.max" => "A imagem não pode exceder 2MB",
        ];
    }
}';
}

function getUpdateCategoryRequest() {
    return '<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool {
        return auth()->user()?->is_admin ?? false;
    }

    public function rules(): array {
        return [
            "name" => "required|string|max:255|unique:categories,name," . $this->category->id,
            "description" => "nullable|string",
            "image" => "nullable|image|mimes:jpeg,png,jpg,gif|max:2048",
            "active" => "boolean",
            "order" => "nullable|integer|min:0",
        ];
    }

    public function messages(): array {
        return [
            "name.required" => "O nome da categoria é obrigatório",
            "name.unique" => "Esta categoria já existe",
            "image.image" => "O arquivo deve ser uma imagem",
            "image.max" => "A imagem não pode exceder 2MB",
        ];
    }
}';
}

function getStoreProductRequest() {
    return '<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool {
        return auth()->user()?->is_admin ?? false;
    }

    public function rules(): array {
        return [
            "category_id" => "required|exists:categories,id",
            "name" => "required|string|max:255|unique:products",
            "short_description" => "nullable|string|max:500",
            "description" => "nullable|string",
            "price" => "required|numeric|min:0",
            "material" => "nullable|string|max:255",
            "height" => "nullable|numeric|min:0",
            "width" => "nullable|numeric|min:0",
            "thickness" => "nullable|numeric|min:0",
            "production_days" => "nullable|integer|min:1",
            "is_featured" => "boolean",
            "is_best_seller" => "boolean",
            "active" => "boolean",
            "images" => "nullable|array",
            "images.*" => "image|mimes:jpeg,png,jpg,gif|max:2048",
        ];
    }

    public function messages(): array {
        return [
            "category_id.required" => "Selecione uma categoria",
            "name.required" => "O nome do produto é obrigatório",
            "name.unique" => "Este produto já existe",
            "price.required" => "O preço é obrigatório",
            "price.numeric" => "O preço deve ser um número",
        ];
    }
}';
}

function getUpdateProductRequest() {
    return '<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool {
        return auth()->user()?->is_admin ?? false;
    }

    public function rules(): array {
        return [
            "category_id" => "required|exists:categories,id",
            "name" => "required|string|max:255|unique:products,name," . $this->product->id,
            "short_description" => "nullable|string|max:500",
            "description" => "nullable|string",
            "price" => "required|numeric|min:0",
            "material" => "nullable|string|max:255",
            "height" => "nullable|numeric|min:0",
            "width" => "nullable|numeric|min:0",
            "thickness" => "nullable|numeric|min:0",
            "production_days" => "nullable|integer|min:1",
            "is_featured" => "boolean",
            "is_best_seller" => "boolean",
            "active" => "boolean",
            "images" => "nullable|array",
            "images.*" => "image|mimes:jpeg,png,jpg,gif|max:2048",
        ];
    }

    public function messages(): array {
        return [
            "category_id.required" => "Selecione uma categoria",
            "name.required" => "O nome do produto é obrigatório",
            "name.unique" => "Este produto já existe",
            "price.required" => "O preço é obrigatório",
        ];
    }
}';
}

function getAdminDashboardController() {
    return '<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware([\"auth", "admin"]);
    }

    public function index()
    {
        $stats = [
            "total_products" => Product::count(),
            "total_categories" => Category::count(),
            "total_users" => User::count(),
            "active_products" => Product::where("active", true)->count(),
        ];

        $recent_products = Product::latest()->take(5)->get();
        $categories = Category::all();

        return view("admin.dashboard", compact("stats", "recent_products", "categories"));
    }
}';
}

function getCategoryController() {
    return '<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware([\"auth", "admin"]);
    }

    public function index(Request $request)
    {
        $search = $request->input("search");
        
        $categories = Category::when($search, function ($query, $search) {
            return $query->where("name", "like", "%{$search}%")
                        ->orWhere("description", "like", "%{$search}%");
        })
        ->orderBy("order")
        ->paginate(10);

        return view("admin.categories.index", compact("categories", "search"));
    }

    public function create()
    {
        return view("admin.categories.create");
    }

    public function store(StoreCategoryRequest $request)
    {
        $data = $request->validated();
        
        if ($request->hasFile("image")) {
            $image = $request->file("image");
            $path = $image->store("categories", "public");
            $data["image"] = $path;
        }

        $data["slug"] = Category::generateSlug($data["name"]);
        $data["active"] = $request->boolean("active", true);
        $data["order"] = $request->input("order", 0);

        Category::create($data);

        return redirect()->route("admin.categories.index")
                       ->with("success", "Categoria criada com sucesso!");
    }

    public function edit(Category $category)
    {
        return view("admin.categories.edit", compact("category"));
    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $data = $request->validated();
        
        if ($request->hasFile("image")) {
            $image = $request->file("image");
            $path = $image->store("categories", "public");
            $data["image"] = $path;
        }

        $data["active"] = $request->boolean("active", true);

        $category->update($data);

        return redirect()->route("admin.categories.index")
                       ->with("success", "Categoria atualizada com sucesso!");
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route("admin.categories.index")
                       ->with("success", "Categoria removida com sucesso!");
    }
}';
}

function getProductController() {
    return '<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware([\"auth", "admin"]);
    }

    public function index(Request $request)
    {
        $search = $request->input("search");
        $category_id = $request->input("category_id");
        
        $products = Product::when($search, function ($query, $search) {
            return $query->where("name", "like", "%{$search}%")
                        ->orWhere("short_description", "like", "%{$search}%");
        })
        ->when($category_id, function ($query, $category_id) {
            return $query->where("category_id", $category_id);
        })
        ->with("category")
        ->paginate(10);

        $categories = Category::all();

        return view("admin.products.index", compact("products", "categories", "search", "category_id"));
    }

    public function create()
    {
        $categories = Category::all();
        return view("admin.products.create", compact("categories"));
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();
        $data["slug"] = Product::generateSlug($data["name"]);
        $data["is_featured"] = $request->boolean("is_featured", false);
        $data["is_best_seller"] = $request->boolean("is_best_seller", false);
        $data["active"] = $request->boolean("active", true);

        $product = Product::create($data);

        if ($request->hasFile("images")) {
            foreach ($request->file("images") as $index => $image) {
                $path = $image->store("products", "public");
                ProductImage::create([
                    "product_id" => $product->id,
                    "image" => $path,
                    "order" => $index,
                    "is_primary" => $index === 0,
                ]);
            }
        }

        return redirect()->route("admin.products.index")
                       ->with("success", "Produto criado com sucesso!");
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view("admin.products.edit", compact("product", "categories"));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $data = $request->validated();
        $data["is_featured"] = $request->boolean("is_featured", false);
        $data["is_best_seller"] = $request->boolean("is_best_seller", false);
        $data["active"] = $request->boolean("active", true);

        $product->update($data);

        if ($request->hasFile("images")) {
            foreach ($request->file("images") as $index => $image) {
                $path = $image->store("products", "public");
                ProductImage::create([
                    "product_id" => $product->id,
                    "image" => $path,
                    "order" => $product->images()->max("order") ?? $index,
                ]);
            }
        }

        return redirect()->route("admin.products.index")
                       ->with("success", "Produto atualizado com sucesso!");
    }

    public function destroy(Product $product)
    {
        $product->images()->delete();
        $product->delete();

        return redirect()->route("admin.products.index")
                       ->with("success", "Produto removido com sucesso!");
    }
}';
}

?>
