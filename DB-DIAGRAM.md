# Estrutura Visual do Banco de Dados - LaserCraft

## 📊 Diagrama de Relacionamentos

```
┌─────────────────┐
│   CATEGORIES    │
├─────────────────┤
│ id (PK)         │
│ name            │
│ slug            │
│ description     │
│ image           │
│ order           │
│ active          │
│ timestamps      │
└────────┬────────┘
         │
         │ 1:N
         │
         ▼
┌─────────────────────┐         ┌──────────────────────┐
│     PRODUCTS        │◄────────│   PRODUCT_IMAGES     │
├─────────────────────┤         ├──────────────────────┤
│ id (PK)             │    N:1  │ id (PK)              │
│ category_id (FK)    │         │ product_id (FK)      │
│ name                │         │ image_path           │
│ slug                │         │ alt_text             │
│ short_description   │         │ order                │
│ description         │         │ is_primary           │
│ price               │         │ timestamps           │
│ material            │         └──────────────────────┘
│ height              │
│ width               │
│ thickness           │
│ production_days     │
│ is_featured         │
│ is_best_seller      │
│ active              │
│ seo_title           │
│ seo_description     │
│ seo_keywords        │
│ view_count          │
│ timestamps          │
└─────────────────────┘

┌─────────────────┐
│    SETTINGS     │
├─────────────────┤
│ id (PK)         │
│ whatsapp        │
│ instagram       │
│ facebook        │
│ email           │
│ address         │
│ phone           │
│ institutional.. │
│ hero_title      │
│ hero_subtitle   │
│ site_title      │
│ site_description│
│ logo            │
│ favicon         │
│ currency        │
│ timezone        │
│ timestamps      │
└─────────────────┘
```

---

## 🔗 Relacionamentos Eloquent

```
Category
├── hasMany: products()
├── hasMany: activeProducts()
└── hasMany: featuredProducts()

Product
├── belongsTo: category()
├── hasMany: images()
├── hasOne: primaryImage()
└── hasMany: orderedImages()

ProductImage
└── belongsTo: product()

Setting (Singleton)
└── Sem relacionamentos (configurações globais)
```

---

## 📈 Fluxo de Dados

### Visualizar um Produto
```
1. GET /products/{slug}
   ↓
2. Product::where('slug', $slug)->with(['category', 'orderedImages'])->first()
   ↓
3. Retorna:
   - Produto com todos os dados
   - Categoria associada
   - Todas as imagens ordenadas
   ↓
4. View renderiza produto com imagens
```

### Listar Categorias
```
1. GET /categories
   ↓
2. Category::active()->ordered()->with('activeProducts')->get()
   ↓
3. Retorna:
   - Todas as categorias ativas
   - Produtos ativos de cada categoria
   ↓
4. View renderiza categorias com seus produtos
```

---

## 🗂️ Índices de Performance

```
categories
├── slug (unique) - Buscas por URL
└── active - Filtrar ativos/inativos

products
├── category_id - Filtrar por categoria
├── slug (unique) - Buscas por URL
├── active - Filtrar status
├── is_featured - Produtos em destaque
└── is_best_seller - Mais vendidos

product_images
├── product_id - Imagens de um produto
├── is_primary - Imagem principal
└── (product_id, order) - Imagens ordenadas
```

---

## 📝 Exemplo de Dados

### Categories
```
┌────┬────────────┬────────────┬─────────────────┐
│ id │ name       │ slug       │ active          │
├────┼────────────┼────────────┼─────────────────┤
│ 1  │ Decoração  │ decoracao  │ true            │
│ 2  │ Corporativo│ corporativo│ true            │
│ 3  │ Moda       │ moda       │ true            │
└────┴────────────┴────────────┴─────────────────┘
```

### Products
```
┌────┬──────────────────┬──────────────┬────────┬────────┐
│ id │ name             │ category_id  │ price  │ active │
├────┼──────────────────┼──────────────┼────────┼────────┤
│ 1  │ Placa Premium    │ 1            │ 89.99  │ true   │
│ 2  │ Troféu Custom    │ 2            │ 149.99 │ true   │
│ 3  │ Joia Artesanal   │ 3            │ 199.99 │ true   │
└────┴──────────────────┴──────────────┴────────┴────────┘
```

### Product_Images
```
┌────┬────────────┬──────────────────┬─────────────┬────────────┐
│ id │ product_id │ image_path       │ order       │ is_primary │
├────┼────────────┼──────────────────┼─────────────┼────────────┤
│ 1  │ 1          │ products/p1_1.jpg│ 0           │ true       │
│ 2  │ 1          │ products/p1_2.jpg│ 1           │ false      │
│ 3  │ 1          │ products/p1_3.jpg│ 2           │ false      │
└────┴────────────┴──────────────────┴─────────────┴────────────┘
```

### Settings
```
┌────┬──────────────┬─────────────────────┬────────────────┐
│ id │ whatsapp     │ hero_title          │ currency       │
├────┼──────────────┼─────────────────────┼────────────────┤
│ 1  │ 11999999999  │ Criatividade Cortada│ BRL            │
└────┴──────────────┴─────────────────────┴────────────────┘
```

---

## 🔄 Ciclo de Vida

### Criar um Produto
```
1. POST /admin/products
   ↓
2. ProductController@store
   ↓
3. Product::create([
     'name' => 'Nome',
     'category_id' => $category->id,
     'price' => 99.99,
     ...
   ])
   ↓
4. ProductImage::create([...]) × N
   ↓
5. Salvo no banco de dados
```

### Atualizar Configurações
```
1. POST /admin/settings
   ↓
2. Setting::updateOrCreate('whatsapp', '11999999999')
   ↓
3. Salvo/Atualizado no banco
```

---

## 🎯 Queries Otimizadas

### ✅ BOA - Com Eager Loading
```php
$products = Product::with('category', 'orderedImages')
    ->active()
    ->limit(10)
    ->get();
```

### ❌ RUIM - N+1 Query
```php
$products = Product::active()->limit(10)->get();
foreach ($products as $product) {
    echo $product->category->name; // Query extra!
    foreach ($product->images as $image) {} // Mais queries!
}
```

---

## 📊 Contagem de Relacionamentos

### ✅ Otimizado
```php
$categories = Category::withCount('products')->get();
foreach ($categories as $cat) {
    echo $cat->products_count; // Sem query extra
}
```

### ❌ Não otimizado
```php
$categories = Category::all();
foreach ($categories as $cat) {
    echo $cat->products()->count(); // Query extra!
}
```

---

## 🚀 Escalabilidade

### Futuros Relacionamentos
```
CUSTOMERS → ORDERS
ORDERS → PRODUCT_ITEMS
REVIEWS → PRODUCTS
COUPONS → PRODUCTS
INVENTORY → PRODUCTS
```

### Considere Adicionar
- Soft deletes para dados históricos
- Auditoria de mudanças
- Tags para produtos
- Avaliações e comentários
- Carrinho de compras
- Pedidos

---

## 💡 Boas Práticas Implementadas

✅ **Migrations** - Versionamento de schema
✅ **Models** - Lógica de negócio encapsulada
✅ **Relacionamentos** - Bem definidos e testados
✅ **Scopes** - Queries reutilizáveis
✅ **Factories** - Dados de teste fáceis
✅ **Seeders** - Dados iniciais automáticos
✅ **Índices** - Performance otimizada
✅ **Validação** - Em level de aplicação
✅ **Timestamps** - Auditoria automática
✅ **Soft Deletes** - Pronto para implementar

---

## 📚 Documentação Relacionada

- **DATABASE.md** - Detalhes completos de todas as tabelas
- **DB-QUICK-START.md** - Guia rápido de comandos
- **BLADE-EXAMPLES.md** - Exemplos de uso em views
- **ExampleController.php** - Exemplos de controllers

---

**Criado em:** 2024
**Status:** ✅ Pronto para desenvolvimento
**Última atualização:** 2024-01-15
