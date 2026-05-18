# Guia Rápido - Banco de Dados LaserCraft

## 🚀 Comandos Essenciais

### Executar Migrations
```bash
php artisan migrate
```

### Executar Migrations com Seeders
```bash
php artisan migrate:refresh --seed
```

### Reverter Última Migration
```bash
php artisan migrate:rollback
```

### Resetar Banco Completamente
```bash
php artisan migrate:reset
```

---

## 📊 Modelos e Relacionamentos

### Category (Categoria)
- **hasMany** products
- **hasMany** activeProducts
- **hasMany** featuredProducts

### Product (Produto)
- **belongsTo** category
- **hasMany** images
- **hasOne** primaryImage
- **hasMany** orderedImages

### ProductImage (Imagem)
- **belongsTo** product

### Setting (Configuração)
- Singleton (apenas um registro)

---

## 💾 Tabelas Criadas

1. **categories** - Categorias de produtos
2. **products** - Produtos com detalhes completos
3. **product_images** - Imagens dos produtos
4. **settings** - Configurações globais do site

---

## 🔑 Campos Principais

### Products
- ✅ nome, slug, descrição curta, descrição completa
- ✅ preço, material
- ✅ altura, largura, espessura
- ✅ prazo de produção (em dias)
- ✅ destaque (is_featured), mais vendido (is_best_seller)
- ✅ ativo (active)
- ✅ SEO (seo_title, seo_description, seo_keywords)

### Settings
- ✅ whatsapp, instagram, facebook, email
- ✅ endereço, telefone
- ✅ texto institucional
- ✅ hero title, hero subtitle
- ✅ moeda, fuso horário

---

## 📝 Factories (Gerar Dados de Teste)

```php
// No console Tinker:
php artisan tinker

// Criar 10 categorias
>>> Category::factory(10)->create()

// Criar 5 produtos destaque
>>> Product::factory(5)->featured()->create()

// Criar 20 produtos normais
>>> Product::factory(20)->create()

// Criar imagens para um produto
>>> $product = Product::first()
>>> ProductImage::factory(3)->for($product)->create()
```

---

## 🔍 Exemplos de Queries

```php
// Scopes de Category
Category::active()->ordered()->get()

// Scopes de Product
Product::active()->featured()->get()
Product::bestSellers()->get()
Product::byCategory($id)->get()
Product::byMaterial('MDF')->get()
Product::priceBetween(100, 500)->get()
Product::search('termo')->get()

// Eager Loading
Product::with('category', 'orderedImages')->get()
Category::with('activeProducts')->get()

// Contagem
Category::withCount('products')->get()
```

---

## 📱 Acesso a Configurações

```php
// No Controller/View:
use App\Models\Setting;

$settings = Setting::first();

// Ou usando helper:
Setting::get('whatsapp')
Setting::get('hero_title')

// Links formatados:
$settings->whatsapp_link      // https://wa.me/5551985450905
$settings->instagram_link     // https://instagram.com/@lasercraft
$settings->facebook_link      // https://facebook.com/lasercraft

// Atualizar:
Setting::updateOrCreate('hero_title', 'Novo Título')
```

---

## ✨ Getters Customizados

```php
// Product
$product->formatted_price      // "R$ 123,45"
$product->production_time      // "5 dias"

// ProductImage
$image->image_url              // URL completa da imagem
```

---

## 🗂️ Estrutura de Pastas

```
app/Models/
├── Category.php
├── Product.php
├── ProductImage.php
└── Setting.php

database/
├── factories/
│   ├── CategoryFactory.php
│   ├── ProductFactory.php
│   └── ProductImageFactory.php
├── migrations/
│   ├── ..._create_categories_table.php
│   ├── ..._create_products_table.php
│   ├── ..._create_product_images_table.php
│   └── ..._create_settings_table.php
└── seeders/
    └── DatabaseSeeder.php
```

---

## 📖 Documentação Completa

Veja **DATABASE.md** para documentação detalhada de todas as tabelas, relacionamentos e exemplos.

---

## 🔄 Workflow Recomendado

1. **Primeiro setup:**
   ```bash
   php artisan migrate:fresh --seed
   ```

2. **Adicionar novos campos:**
   - Criar nova migration
   - Atualizar Model se necessário
   - Executar: `php artisan migrate`

3. **Refatorar banco:**
   ```bash
   php artisan migrate:reset
   php artisan migrate --seed
   ```

---

## ⚙️ Próximos Passos

- [ ] Criar Controllers CRUD
- [ ] Adicionar validações (FormRequest)
- [ ] Implementar rotas API
- [ ] Criar admin dashboard
- [ ] Desenvolver página pública de produtos

---

**Última atualização:** 2024
**Status:** ✅ Pronto para desenvolvimento
