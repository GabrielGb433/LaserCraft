<?php
/**
 * ADMIN PANEL SETUP SCRIPT
 * Execute via http://localhost/admin-setup.php
 * Ou via CLI: php admin-setup.php
 */

$projectRoot = __DIR__;
$baseDir = $projectRoot;

// Helper para criar diretórios
function ensureDirectory($path) {
    if (!is_dir($path)) {
        mkdir($path, 0755, true);
    }
}

// Helper para criar arquivo
function createFile($path, $content) {
    $dir = dirname($path);
    ensureDirectory($dir);
    if (!file_exists($path)) {
        file_put_contents($path, $content);
        return true;
    }
    return false;
}

echo "🚀 Iniciando setup do painel administrativo...\n\n";

// ============ MIGRATIONS ============
echo "📋 Criando migrations...\n";

$migrationAddIsAdmin = <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'is_admin')) {
                $table->boolean('is_admin')->default(false)->after('email_verified_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'is_admin')) {
                $table->dropColumn('is_admin');
            }
        });
    }
};
PHP;

createFile(
    "$baseDir/database/migrations/2024_01_01_000010_add_is_admin_to_users_table.php",
    $migrationAddIsAdmin
);
echo "   ✓ Migration criada\n";

// ============ MIDDLEWARE ============
echo "📋 Criando Middleware...\n";

$middlewareCode = <<<'PHP'
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !auth()->user()->is_admin) {
            return redirect('/')->with('error', 'Acesso não autorizado');
        }

        return $next($request);
    }
}
PHP;

createFile("$baseDir/app/Http/Middleware/AdminMiddleware.php", $middlewareCode);
echo "   ✓ AdminMiddleware criado\n";

// ============ POLICIES ============
echo "📋 Criando Policies...\n";

$categoryPolicyCode = <<<'PHP'
<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;

class CategoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_admin;
    }

    public function view(User $user, Category $category): bool
    {
        return $user->is_admin;
    }

    public function create(User $user): bool
    {
        return $user->is_admin;
    }

    public function update(User $user, Category $category): bool
    {
        return $user->is_admin;
    }

    public function delete(User $user, Category $category): bool
    {
        return $user->is_admin;
    }

    public function restore(User $user, Category $category): bool
    {
        return $user->is_admin;
    }

    public function forceDelete(User $user, Category $category): bool
    {
        return $user->is_admin;
    }
}
PHP;

createFile("$baseDir/app/Policies/CategoryPolicy.php", $categoryPolicyCode);
echo "   ✓ CategoryPolicy criado\n";

$productPolicyCode = <<<'PHP'
<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_admin;
    }

    public function view(User $user, Product $product): bool
    {
        return $user->is_admin;
    }

    public function create(User $user): bool
    {
        return $user->is_admin;
    }

    public function update(User $user, Product $product): bool
    {
        return $user->is_admin;
    }

    public function delete(User $user, Product $product): bool
    {
        return $user->is_admin;
    }

    public function restore(User $user, Product $product): bool
    {
        return $user->is_admin;
    }

    public function forceDelete(User $user, Product $product): bool
    {
        return $user->is_admin;
    }
}
PHP;

createFile("$baseDir/app/Policies/ProductPolicy.php", $productPolicyCode);
echo "   ✓ ProductPolicy criado\n";

// ============ FORM REQUESTS ============
echo "📋 Criando Form Requests...\n";

$storeCategoryRequest = <<<'PHP'
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()?->is_admin ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'active' => 'boolean',
            'order' => 'nullable|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'O nome da categoria é obrigatório',
            'name.unique' => 'Esta categoria já existe',
            'image.image' => 'O arquivo deve ser uma imagem',
            'image.max' => 'A imagem não pode exceder 2MB',
        ];
    }
}
PHP;

createFile("$baseDir/app/Http/Requests/StoreCategoryRequest.php", $storeCategoryRequest);
echo "   ✓ StoreCategoryRequest criado\n";

$updateCategoryRequest = <<<'PHP'
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()?->is_admin ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:categories,name,' . $this->category->id,
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'active' => 'boolean',
            'order' => 'nullable|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'O nome da categoria é obrigatório',
            'name.unique' => 'Esta categoria já existe',
            'image.image' => 'O arquivo deve ser uma imagem',
            'image.max' => 'A imagem não pode exceder 2MB',
        ];
    }
}
PHP;

createFile("$baseDir/app/Http/Requests/UpdateCategoryRequest.php", $updateCategoryRequest);
echo "   ✓ UpdateCategoryRequest criado\n";

$storeProductRequest = <<<'PHP'
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()?->is_admin ?? false;
    }

    public function rules(): array
    {
        return [
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255|unique:products',
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'material' => 'nullable|string|max:255',
            'height' => 'nullable|numeric|min:0',
            'width' => 'nullable|numeric|min:0',
            'thickness' => 'nullable|numeric|min:0',
            'production_days' => 'nullable|integer|min:1',
            'is_featured' => 'boolean',
            'is_best_seller' => 'boolean',
            'active' => 'boolean',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Selecione uma categoria',
            'name.required' => 'O nome do produto é obrigatório',
            'name.unique' => 'Este produto já existe',
            'price.required' => 'O preço é obrigatório',
            'price.numeric' => 'O preço deve ser um número',
        ];
    }
}
PHP;

createFile("$baseDir/app/Http/Requests/StoreProductRequest.php", $storeProductRequest);
echo "   ✓ StoreProductRequest criado\n";

$updateProductRequest = <<<'PHP'
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()?->is_admin ?? false;
    }

    public function rules(): array
    {
        return [
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255|unique:products,name,' . $this->product->id,
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'material' => 'nullable|string|max:255',
            'height' => 'nullable|numeric|min:0',
            'width' => 'nullable|numeric|min:0',
            'thickness' => 'nullable|numeric|min:0',
            'production_days' => 'nullable|integer|min:1',
            'is_featured' => 'boolean',
            'is_best_seller' => 'boolean',
            'active' => 'boolean',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Selecione uma categoria',
            'name.required' => 'O nome do produto é obrigatório',
            'name.unique' => 'Este produto já existe',
            'price.required' => 'O preço é obrigatório',
        ];
    }
}
PHP;

createFile("$baseDir/app/Http/Requests/UpdateProductRequest.php", $updateProductRequest);
echo "   ✓ UpdateProductRequest criado\n";

// ============ CONTROLLERS ============
echo "📋 Criando Controllers...\n";

$adminDashboardController = <<<'PHP'
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index()
    {
        $stats = [
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'total_users' => User::count(),
            'active_products' => Product::where('active', true)->count(),
        ];

        $recent_products = Product::latest()->take(5)->get();
        $categories = Category::all();

        return view('admin.dashboard', compact('stats', 'recent_products', 'categories'));
    }
}
PHP;

createFile("$baseDir/app/Http/Controllers/Admin/AdminDashboardController.php", $adminDashboardController);
echo "   ✓ AdminDashboardController criado\n";

$categoryController = <<<'PHP'
<?php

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
        $this->middleware(['auth', 'admin']);
    }

    public function index(Request $request)
    {
        $search = $request->input('search');
        
        $categories = Category::when($search, function ($query, $search) {
            return $query->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
        })
        ->orderBy('order')
        ->paginate(10);

        return view('admin.categories.index', compact('categories', 'search'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(StoreCategoryRequest $request)
    {
        $data = $request->validated();
        
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $path = $image->store('categories', 'public');
            $data['image'] = $path;
        }

        $data['slug'] = Category::generateSlug($data['name']);
        $data['active'] = $request->boolean('active', true);
        $data['order'] = $request->input('order', 0);

        Category::create($data);

        return redirect()->route('admin.categories.index')
                       ->with('success', 'Categoria criada com sucesso!');
    }

    public function show(Category $category)
    {
        return view('admin.categories.show', compact('category'));
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $data = $request->validated();
        
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $path = $image->store('categories', 'public');
            $data['image'] = $path;
        }

        $data['active'] = $request->boolean('active', true);

        $category->update($data);

        return redirect()->route('admin.categories.index')
                       ->with('success', 'Categoria atualizada com sucesso!');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('admin.categories.index')
                       ->with('success', 'Categoria removida com sucesso!');
    }
}
PHP;

createFile("$baseDir/app/Http/Controllers/Admin/CategoryController.php", $categoryController);
echo "   ✓ CategoryController criado\n";

$productController = <<<'PHP'
<?php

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
        $this->middleware(['auth', 'admin']);
    }

    public function index(Request $request)
    {
        $search = $request->input('search');
        $category_id = $request->input('category_id');
        
        $products = Product::when($search, function ($query, $search) {
            return $query->where('name', 'like', "%{$search}%")
                        ->orWhere('short_description', 'like', "%{$search}%");
        })
        ->when($category_id, function ($query, $category_id) {
            return $query->where('category_id', $category_id);
        })
        ->with('category')
        ->paginate(10);

        $categories = Category::all();

        return view('admin.products.index', compact('products', 'categories', 'search', 'category_id'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Product::generateSlug($data['name']);
        $data['is_featured'] = $request->boolean('is_featured', false);
        $data['is_best_seller'] = $request->boolean('is_best_seller', false);
        $data['active'] = $request->boolean('active', true);

        $product = Product::create($data);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $path,
                    'order' => $index,
                    'is_primary' => $index === 0,
                ]);
            }
        }

        return redirect()->route('admin.products.index')
                       ->with('success', 'Produto criado com sucesso!');
    }

    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $data = $request->validated();
        $data['is_featured'] = $request->boolean('is_featured', false);
        $data['is_best_seller'] = $request->boolean('is_best_seller', false);
        $data['active'] = $request->boolean('active', true);

        $product->update($data);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $path,
                    'order' => $product->images()->max('order') ?? $index,
                ]);
            }
        }

        return redirect()->route('admin.products.index')
                       ->with('success', 'Produto atualizado com sucesso!');
    }

    public function destroy(Product $product)
    {
        $product->images()->delete();
        $product->delete();

        return redirect()->route('admin.products.index')
                       ->with('success', 'Produto removido com sucesso!');
    }
}
PHP;

createFile("$baseDir/app/Http/Controllers/Admin/ProductController.php", $productController);
echo "   ✓ ProductController criado\n";

echo "\n✅ Setup concluído!\n\n";
echo "Próximos passos:\n";
echo "1. Execute as migrations: php artisan migrate\n";
echo "2. Crie as views em resources/views/admin/\n";
echo "3. Configure as rotas em routes/web.php\n";
echo "4. Crie um usuário admin: php artisan tinker\n";
echo "   >>> User::first()->update(['is_admin' => true])\n";

?>
