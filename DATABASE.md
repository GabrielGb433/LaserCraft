# Estrutura do Banco de Dados - LaserCraft

## Visão Geral

Este documento descreve a estrutura completa do banco de dados para o sistema LaserCraft, incluindo tabelas, relacionamentos e modelos Eloquent.

## Tabelas

### 1. Categories (Categorias)

Armazena as categorias de produtos.

| Campo | Tipo | Descrição |
|-------|------|-----------|
| id | bigint | ID único |
| name | string | Nome da categoria |
| slug | string | URL-friendly name |
| description | text | Descrição da categoria |
| image | string | Imagem da categoria |
| order | integer | Ordem de exibição |
| active | boolean | Status ativo/inativo |
| timestamps | | created_at, updated_at |

**Índices:**
- `slug` (unique)
- `active`

---

### 2. Products (Produtos)

Armazena os produtos da loja.

| Campo | Tipo | Descrição |
|-------|------|-----------|
| id | bigint | ID único |
| category_id | bigint | FK para Categories |
| name | string | Nome do produto |
| slug | string | URL-friendly name |
| short_description | text | Descrição curta |
| description | longtext | Descrição completa |
| price | decimal(10,2) | Preço em BRL |
| material | string | Material (MDF, Acrílico, etc) |
| height | decimal(8,2) | Altura em cm |
| width | decimal(8,2) | Largura em cm |
| thickness | decimal(8,2) | Espessura em mm |
| production_days | integer | Prazo de produção em dias |
| is_featured | boolean | Marcado como destaque |
| is_best_seller | boolean | Marcado como mais vendido |
| active | boolean | Status ativo/inativo |
| seo_title | string | Título para SEO |
| seo_description | text | Descrição para SEO |
| seo_keywords | text | Palavras-chave para SEO |
| view_count | integer | Contador de visualizações |
| timestamps | | created_at, updated_at |

**Índices:**
- `category_id`
- `slug` (unique)
- `active`
- `is_featured`
- `is_best_seller`

---

### 3. Product_Images (Imagens de Produtos)

Armazena múltiplas imagens por produto.

| Campo | Tipo | Descrição |
|-------|------|-----------|
| id | bigint | ID único |
| product_id | bigint | FK para Products |
| image_path | string | Caminho da imagem |
| alt_text | string | Texto alternativo |
| order | integer | Ordem de exibição |
| is_primary | boolean | Imagem principal |
| timestamps | | created_at, updated_at |

**Índices:**
- `product_id`
- `is_primary`
- `(product_id, order)`

---

### 4. Settings (Configurações)

Armazena configurações globais do site.

| Campo | Tipo | Descrição |
|-------|------|-----------|
| id | bigint | ID único |
| whatsapp | string | Número do WhatsApp |
| instagram | string | Username do Instagram |
| facebook | string | URL do Facebook |
| email | string | Email de contato |
| address | text | Endereço físico |
| phone | string | Telefone |
| institutional_text | longtext | Texto institucional |
| hero_title | string | Título do Hero |
| hero_subtitle | string | Subtítulo do Hero |
| site_title | string | Título do site |
| site_description | text | Descrição do site (SEO) |
| logo | string | Logo do site |
| favicon | string | Favicon |
| currency | string | Moeda (padrão: BRL) |
| timezone | string | Fuso horário |
| timestamps | | created_at, updated_at |

---

## Relacionamentos Eloquent

### Category Model

```php
// Obter todos os produtos da categoria
$category->products();

// Obter apenas produtos ativos
$category->activeProducts();

// Obter apenas produtos em destaque
$category->featuredProducts();

// Scopes úteis
Category::active()->ordered()->get();
```

### Product Model

```php
// Obter a categoria
$product->category();

// Obter todas as imagens
$product->images();

// Obter a imagem principal
$product->primaryImage();

// Obter imagens ordenadas
$product->orderedImages();

// Scopes úteis
Product::active()->get();
Product::featured()->get();
Product::bestSellers()->get();
Product::byCategory($categoryId)->get();
Product::byMaterial('MDF')->get();
Product::priceBetween(100, 500)->get();
Product::search('termo')->get();

// Getters customizados
$product->formatted_price;      // "R$ 123,45"
$product->production_time;      // "5 dias"
```

### ProductImage Model

```php
// Obter o produto
$image->product();

// Scopes úteis
ProductImage::primary()->get();

// Getters customizados
$image->image_url;  // URL completa da imagem
```

### Setting Model

```php
// Obter uma configuração
Setting::get('whatsapp');

// Atualizar/criar uma configuração
Setting::updateOrCreate('hero_title', 'Novo Título');

// Obter links formatados
$setting->whatsapp_link;      // https://wa.me/5551985450905
$setting->instagram_link;     // https://instagram.com/lasercraft
$setting->facebook_link;      // https://facebook.com/lasercraft
```

---

## Executar Migrations

### Criar o banco de dados do zero

```bash
php artisan migrate
```

### Reverter última migration

```bash
php artisan migrate:rollback
```

### Reverter todas as migrations

```bash
php artisan migrate:reset
```

### Refrescar o banco (rollback + migrate)

```bash
php artisan migrate:refresh
```

### Refrescar com seeds

```bash
php artisan migrate:refresh --seed
```

---

## Seeders (Dados de Teste)

### Executar seeds

```bash
# Executar todos os seeders
php artisan db:seed

# Executar seeder específico
php artisan db:seed --class=DatabaseSeeder

# Refrescar com seeds
php artisan migrate:refresh --seed
```

---

## Factories (Gerador de Dados)

### Usar factories em testes ou console

```php
// Criar 10 categorias
Category::factory(10)->create();

// Criar categoria inativa
Category::factory()->inactive()->create();

// Criar 10 produtos
Product::factory(10)->create();

// Criar produto em destaque
Product::factory()->featured()->create();

// Criar produto mais vendido
Product::factory()->bestSeller()->create();

// Criar produtos com categoria específica
$category = Category::first();
Product::factory(5)->for($category)->create();

// Criar imagens
ProductImage::factory(3)->for($product)->create();
```

---

## Boas Práticas Implementadas

### ✅ Migrations

- Timestamps automáticos em todas as tabelas
- Foreign keys com cascata delete
- Índices para melhor performance
- Nomes descritivos de colunas
- Types corretos (boolean, decimal, etc)

### ✅ Models

- Fillable definido corretamente
- Casts para tipos de dados
- Scopes reutilizáveis
- Relacionamentos bem definidos
- Métodos helper (getters customizados)
- Documentação em docblocks

### ✅ Factories

- Estados customizados (featured, inactive, etc)
- Relacionamentos automáticos
- Dados realistas com Faker

### ✅ Database

- Estrutura normalizada
- Constraints de integridade
- Índices para queries frequentes
- Soft deletes não necessários neste caso

---

## Exemplos de Uso

### Listar produtos em destaque por categoria

```php
$category = Category::with('featuredProducts')->find($id);
```

### Buscar produto com imagens ordenadas

```php
$product = Product::with('orderedImages')->where('slug', $slug)->first();
```

### Obter as 5 categorias ativas ordenadas com seus 3 melhores produtos

```php
$categories = Category::active()
    ->ordered()
    ->with(['featuredProducts' => function ($query) {
        $query->limit(3);
    }])
    ->get();
```

### Contagem de produtos por categoria

```php
$stats = Category::withCount('products')->get();
```

### Incrementar visualizações de um produto

```php
$product->incrementViewCount();
```

---

## Estrutura de Pastas

```
app/
├── Models/
│   ├── Category.php
│   ├── Product.php
│   ├── ProductImage.php
│   └── Setting.php

database/
├── migrations/
│   ├── 2024_01_01_000001_create_categories_table.php
│   ├── 2024_01_01_000002_create_products_table.php
│   ├── 2024_01_01_000003_create_product_images_table.php
│   └── 2024_01_01_000004_create_settings_table.php
│
├── factories/
│   ├── CategoryFactory.php
│   ├── ProductFactory.php
│   └── ProductImageFactory.php
│
└── seeders/
    └── DatabaseSeeder.php
```

---

## Próximos Passos

1. **Controllers**: Criar controllers CRUD para gerenciar products e categories
2. **Validações**: Adicionar FormRequest com rules customizadas
3. **APIs**: Criar rotas API RESTful
4. **Admin Panel**: Desenvolver dashboard administrativo
5. **Storefront**: Criar páginas públicas de produtos

---

## Contato

Para dúvidas sobre a estrutura, consulte a documentação do Laravel:
- [Eloquent Relationships](https://laravel.com/docs/eloquent-relationships)
- [Database Migrations](https://laravel.com/docs/migrations)
- [Factories](https://laravel.com/docs/eloquent-factories)
