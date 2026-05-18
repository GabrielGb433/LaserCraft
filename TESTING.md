# 🧪 Testes - Estrutura de Banco de Dados

## Verificar Migrations

### Via Terminal
```bash
# Ver status das migrations
php artisan migrate:status

# Executar todas as migrations
php artisan migrate

# Executar migration específica
php artisan migrate --path=database/migrations/2024_01_01_000001_create_categories_table.php

# Reverter última
php artisan migrate:rollback

# Reverter todas
php artisan migrate:reset

# Refresh (reset + migrate)
php artisan migrate:refresh

# Refresh com seed
php artisan migrate:refresh --seed
```

---

## Testar via Tinker (CLI interativo)

```bash
php artisan tinker
```

### Testes de Categoria
```php
# Criar categoria
>>> $cat = App\Models\Category::create([
    'name' => 'Test Category',
    'slug' => 'test-category',
    'description' => 'Test Description',
    'active' => true
])

# Listar todas
>>> App\Models\Category::all()

# Listar ativas
>>> App\Models\Category::active()->get()

# Contar
>>> App\Models\Category::count()

# Excluir
>>> $cat->delete()
```

### Testes de Produto
```php
# Criar produto
>>> $product = App\Models\Product::create([
    'category_id' => 1,
    'name' => 'Placa Premium',
    'slug' => 'placa-premium',
    'short_description' => 'Descrição curta',
    'description' => 'Descrição longa completa',
    'price' => 89.99,
    'material' => 'MDF',
    'production_days' => 3,
    'active' => true
])

# Com relacionamento
>>> $product->category

# Adicionar imagem
>>> $product->images()->create([
    'image_path' => 'products/test.jpg',
    'alt_text' => 'Test Image',
    'is_primary' => true
])

# Listar imagens
>>> $product->images

# Imagens ordenadas
>>> $product->orderedImages

# Imagem principal
>>> $product->primaryImage

# Scopes
>>> App\Models\Product::featured()->get()
>>> App\Models\Product::bestSellers()->get()
>>> App\Models\Product::byMaterial('MDF')->get()
>>> App\Models\Product::priceBetween(50, 150)->get()
>>> App\Models\Product::search('premium')->get()

# Getters customizados
>>> $product->formatted_price
>>> $product->production_time

# Incrementar visualizações
>>> $product->incrementViewCount()

# Verificar contador
>>> $product->view_count
```

### Testes de Imagem
```php
# Criar imagem
>>> $image = App\Models\ProductImage::create([
    'product_id' => 1,
    'image_path' => 'products/img.jpg',
    'alt_text' => 'Image Alt',
    'order' => 0,
    'is_primary' => true
])

# Acessar produto
>>> $image->product

# URL da imagem
>>> $image->image_url

# Listar imagens primárias
>>> App\Models\ProductImage::primary()->get()
```

### Testes de Settings
```php
# Criar/atualizar
>>> App\Models\Setting::create([
    'whatsapp' => '11999999999',
    'instagram' => '@lasercraft',
    'hero_title' => 'Criatividade Cortada a Laser',
    'hero_subtitle' => 'Transformamos suas ideias'
])

# Obter uma
>>> App\Models\Setting::first()

# Helper method
>>> App\Models\Setting::get('whatsapp')

# Atualizar
>>> App\Models\Setting::updateOrCreate('whatsapp', '11988888888')

# Links formatados
>>> $setting = App\Models\Setting::first()
>>> $setting->whatsapp_link
>>> $setting->instagram_link
>>> $setting->facebook_link
```

### Testes de Relacionamentos
```php
# Category com produtos
>>> $cat = App\Models\Category::with('products')->first()
>>> $cat->products

# Category com produtos ativos
>>> $cat->activeProducts

# Category com produtos destaque
>>> $cat->featuredProducts

# Product com categoria
>>> $product = App\Models\Product::with('category')->first()
>>> $product->category->name

# Product com todas as imagens
>>> $product = App\Models\Product::with('images')->first()
>>> $product->images->count()

# Product com imagem principal
>>> $product = App\Models\Product::with('primaryImage')->first()
>>> $product->primaryImage

# Category com contagem de produtos
>>> App\Models\Category::withCount('products')->first()
```

---

## Factories - Gerar Dados

```php
# Apenas 1 categoria
>>> App\Models\Category::factory()->create()

# 10 categorias
>>> App\Models\Category::factory(10)->create()

# Categoria inativa
>>> App\Models\Category::factory()->inactive()->create()

# 1 produto
>>> App\Models\Product::factory()->create()

# 10 produtos
>>> App\Models\Product::factory(10)->create()

# Produto em destaque
>>> App\Models\Product::factory()->featured()->create()

# Produto mais vendido
>>> App\Models\Product::factory()->bestSeller()->create()

# Produto inativo
>>> App\Models\Product::factory()->inactive()->create()

# Produto com categoria específica
>>> $cat = App\Models\Category::first()
>>> App\Models\Product::factory(5)->for($cat)->create()

# Imagem de um produto
>>> $product = App\Models\Product::first()
>>> App\Models\ProductImage::factory()->for($product)->create()

# 3 imagens
>>> App\Models\ProductImage::factory(3)->for($product)->create()

# Imagem primária
>>> App\Models\ProductImage::factory()->primary()->for($product)->create()
```

---

## Seeders - Dados Iniciais

```bash
# Executar seeders
php artisan db:seed

# Seeders + migrations
php artisan migrate:refresh --seed

# Seeders com saída verbose
php artisan db:seed -v
```

**O DatabaseSeeder automaticamente cria:**
- 1 usuário admin (admin@lasercraft.com)
- 1 registro de configurações
- 3 categorias (Decoração, Corporativo, Moda)
- 4 produtos por categoria (12 total)
- 3 imagens por produto (36 total)

---

## Verificar Banco de Dados

### Ver tabelas criadas
```bash
sqlite3 database/database.sqlite ".tables"
```

### Ver schema de uma tabela
```bash
sqlite3 database/database.sqlite ".schema products"
```

### Ver dados
```bash
sqlite3 database/database.sqlite "SELECT * FROM products LIMIT 5;"
```

### Contar registros
```bash
sqlite3 database/database.sqlite "SELECT COUNT(*) FROM products;"
```

---

## Testes Automatizados (Exemplo)

```php
// tests/Feature/ProductTest.php
<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_product()
    {
        $category = Category::factory()->create();
        
        $product = Product::factory()
            ->for($category)
            ->create();

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => $product->name,
        ]);
    }

    public function test_product_has_category()
    {
        $product = Product::factory()
            ->for(Category::factory())
            ->create();

        $this->assertNotNull($product->category);
        $this->assertInstanceOf(Category::class, $product->category);
    }

    public function test_can_get_featured_products()
    {
        Product::factory(3)->featured()->create();
        Product::factory(2)->create();

        $featured = Product::featured()->get();

        $this->assertCount(3, $featured);
    }

    public function test_can_search_product()
    {
        Product::factory()->create(['name' => 'Placa Premium']);
        Product::factory()->create(['name' => 'Troféu Custom']);

        $results = Product::search('Placa')->get();

        $this->assertCount(1, $results);
        $this->assertEquals('Placa Premium', $results->first()->name);
    }

    public function test_can_get_product_by_price()
    {
        Product::factory()->create(['price' => 50.00]);
        Product::factory()->create(['price' => 150.00]);
        Product::factory()->create(['price' => 300.00]);

        $products = Product::priceBetween(100, 200)->get();

        $this->assertCount(1, $products);
    }

    public function test_product_has_images()
    {
        $product = Product::factory()
            ->has(ProductImage::factory()->count(3))
            ->create();

        $this->assertCount(3, $product->images);
    }

    public function test_can_get_primary_image()
    {
        $product = Product::factory()
            ->has(ProductImage::factory()->primary())
            ->create();

        $this->assertNotNull($product->primaryImage);
        $this->assertTrue($product->primaryImage->is_primary);
    }
}
```

### Rodar testes
```bash
php artisan test

# Teste específico
php artisan test --filter=ProductTest

# Com saída detalhada
php artisan test -v

# Somente falhos
php artisan test --only-failures
```

---

## Checklist de Verificação

### ✅ Migrations
- [ ] `php artisan migrate:status` mostra todas as migrations
- [ ] `php artisan migrate` executa sem erros
- [ ] Todas as 4 tabelas foram criadas

### ✅ Models
- [ ] `Category::first()` retorna um registro
- [ ] `Product::first()` retorna um registro
- [ ] `ProductImage::first()` retorna um registro
- [ ] `Setting::first()` retorna um registro

### ✅ Relacionamentos
- [ ] `$product->category` retorna categoria
- [ ] `$category->products` retorna produtos
- [ ] `$product->images` retorna imagens
- [ ] `$image->product` retorna produto

### ✅ Scopes
- [ ] `Product::active()->get()` retorna ativos
- [ ] `Product::featured()->get()` retorna em destaque
- [ ] `Product::bestSellers()->get()` retorna mais vendidos
- [ ] `Product::search('termo')->get()` retorna resultados

### ✅ Factories
- [ ] `Category::factory()->create()` cria categoria
- [ ] `Product::factory()->create()` cria produto
- [ ] `ProductImage::factory()->create()` cria imagem

### ✅ Seeders
- [ ] `php artisan migrate:refresh --seed` executa
- [ ] Banco contém dados de teste
- [ ] 3 categorias foram criadas
- [ ] 12 produtos foram criados
- [ ] 36 imagens foram criadas

---

## Troubleshooting

### Erro: "SQLSTATE[HY000]: General error"
```bash
# Resetar banco
php artisan migrate:reset
php artisan migrate
```

### Erro: "Migration already exists"
```bash
# Verificar timestamps das migrations
# Usar timestamps diferentes (ex: 2024_01_01_000001)
```

### Erro: "Foreign key constraint failed"
```bash
# Verificar ordem das migrations
# Category deve vir antes de Product
# Product deve vir antes de ProductImage
```

### Erro: "Table already exists"
```bash
# Deletar database.sqlite
# Executar migrate de novo
php artisan migrate:refresh --seed
```

---

## Performance

### Optimizar queries
```php
# ❌ N+1 Query Problem
$products = Product::all();
foreach ($products as $p) echo $p->category->name;

# ✅ Eager Loading
$products = Product::with('category')->get();
foreach ($products as $p) echo $p->category->name;
```

### Adicionar cache
```php
# Cache relacionamentos
$products = Product::with('category', 'images')
    ->remember(60)
    ->get();
```

---

## Próximos Passos

1. [ ] Criar migrations para:
   - Pedidos (Orders)
   - Itens de pedido (OrderItems)
   - Carrinho (Cart)
   - Avaliações (Reviews)

2. [ ] Implementar:
   - Autenticação de admin
   - CRUD de produtos
   - Upload de imagens
   - Validações

3. [ ] Testes:
   - Testes unitários
   - Testes de feature
   - Testes de API

---

**Última atualização:** 2024-01-15
**Status:** ✅ Pronto para testes
