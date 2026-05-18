{{-- Exemplo de uso dos modelos no Blade --}}

{{-- Exemplo 1: Listar categorias com produtos --}}
@foreach($categories as $category)
    <div class="category">
        <h2>{{ $category->name }}</h2>
        <p>{{ $category->description }}</p>
        
        @forelse($category->activeProducts as $product)
            <div class="product">
                <h3>{{ $product->name }}</h3>
                <p>{{ $product->short_description }}</p>
                <span class="price">{{ $product->formatted_price }}</span>
            </div>
        @empty
            <p>Nenhum produto nesta categoria</p>
        @endforelse
    </div>
@endforeach

{{-- Exemplo 2: Mostrar produto com imagens --}}
<div class="product-detail">
    <h1>{{ $product->name }}</h1>
    
    {{-- Imagem principal --}}
    @if($product->primaryImage)
        <img src="{{ $product->primaryImage->image_url }}" 
             alt="{{ $product->primaryImage->alt_text }}">
    @endif
    
    {{-- Galeria de imagens --}}
    <div class="gallery">
        @foreach($product->orderedImages as $image)
            <img src="{{ $image->image_url }}" 
                 alt="{{ $image->alt_text }}"
                 class="thumbnail">
        @endforeach
    </div>
    
    {{-- Detalhes do produto --}}
    <div class="details">
        <p class="price">{{ $product->formatted_price }}</p>
        <p class="category">Categoria: {{ $product->category->name }}</p>
        <p class="material">Material: {{ $product->material }}</p>
        
        {{-- Dimensões se disponíveis --}}
        @if($product->height || $product->width || $product->thickness)
            <div class="dimensions">
                <h3>Dimensões</h3>
                @if($product->height)
                    <p>Altura: {{ $product->height }} cm</p>
                @endif
                @if($product->width)
                    <p>Largura: {{ $product->width }} cm</p>
                @endif
                @if($product->thickness)
                    <p>Espessura: {{ $product->thickness }} mm</p>
                @endif
            </div>
        @endif
        
        {{-- Prazo de produção --}}
        <p class="production">Prazo: {{ $product->production_time }}</p>
        
        {{-- Badges de destaque --}}
        @if($product->is_featured)
            <span class="badge featured">Em Destaque</span>
        @endif
        @if($product->is_best_seller)
            <span class="badge best-seller">Mais Vendido</span>
        @endif
    </div>
    
    {{-- Descrição completa --}}
    <div class="description">
        <h2>Descrição Completa</h2>
        {!! nl2br($product->description) !!}
    </div>
</div>

{{-- Exemplo 3: Listar produtos em destaque --}}
<section class="featured-products">
    <h2>Produtos em Destaque</h2>
    <div class="products-grid">
        @forelse($featured_products as $product)
            <div class="product-card">
                @if($product->primaryImage)
                    <img src="{{ $product->primaryImage->image_url }}" 
                         alt="{{ $product->name }}">
                @endif
                
                <div class="product-info">
                    <h3>{{ $product->name }}</h3>
                    <p>{{ Str::limit($product->short_description, 80) }}</p>
                    <span class="price">{{ $product->formatted_price }}</span>
                    <a href="{{ route('products.show', $product->slug) }}" 
                       class="btn">Ver Detalhes</a>
                </div>
            </div>
        @empty
            <p>Nenhum produto em destaque</p>
        @endforelse
    </div>
</section>

{{-- Exemplo 4: Menu de categorias --}}
<nav class="categories-menu">
    <ul>
        @foreach(App\Models\Category::active()->ordered()->get() as $category)
            <li>
                <a href="{{ route('products.by-category', $category->slug) }}">
                    {{ $category->name }}
                    <span class="count">({{ $category->activeProducts()->count() }})</span>
                </a>
            </li>
        @endforeach
    </ul>
</nav>

{{-- Exemplo 5: Informações de contato (do Settings) --}}
<footer>
    @php
        $settings = App\Models\Setting::first();
    @endphp
    
    @if($settings)
        <div class="contact-info">
            @if($settings->whatsapp)
                <a href="{{ $settings->whatsapp_link }}" class="whatsapp">
                    {{ $settings->whatsapp }}
                </a>
            @endif
            
            @if($settings->instagram)
                <a href="{{ $settings->instagram_link }}" class="instagram">
                    {{ $settings->instagram }}
                </a>
            @endif
            
            @if($settings->email)
                <a href="mailto:{{ $settings->email }}" class="email">
                    {{ $settings->email }}
                </a>
            @endif
            
            @if($settings->address)
                <p class="address">{{ $settings->address }}</p>
            @endif
        </div>
        
        {{-- Hero Section --}}
        <div class="hero">
            <h1>{{ $settings->hero_title }}</h1>
            <p>{{ $settings->hero_subtitle }}</p>
        </div>
    @endif
</footer>

{{-- Exemplo 6: Filtro de produtos por preço --}}
<form method="GET" action="{{ route('products.filter-price') }}">
    <div class="filter">
        <label>Preço Mínimo (R$)</label>
        <input type="number" name="min_price" step="0.01">
        
        <label>Preço Máximo (R$)</label>
        <input type="number" name="max_price" step="0.01">
        
        <button type="submit">Filtrar</button>
    </div>
</form>

{{-- Exemplo 7: Busca de produtos --}}
<form method="GET" action="{{ route('products.search') }}">
    <input type="text" name="term" placeholder="Buscar produtos...">
    <button type="submit">Buscar</button>
</form>

{{-- Exemplo 8: Mostrar mais vendidos --}}
<section class="best-sellers">
    <h2>Mais Vendidos</h2>
    @foreach(App\Models\Product::bestSellers()->with('primaryImage')->limit(4)->get() as $product)
        <div class="product-item">
            @if($product->primaryImage)
                <img src="{{ $product->primaryImage->image_url }}" 
                     alt="{{ $product->name }}">
            @endif
            <h3>{{ $product->name }}</h3>
            <p>{{ $product->formatted_price }}</p>
        </div>
    @endforeach
</section>

{{-- Exemplo 9: Meta tags para SEO --}}
<head>
    @if($product)
        <title>{{ $product->seo_title ?? $product->name }}</title>
        <meta name="description" 
              content="{{ $product->seo_description ?? $product->short_description }}">
        <meta name="keywords" 
              content="{{ $product->seo_keywords }}">
    @endif
</head>

{{-- Exemplo 10: Schema.json para SEO estruturado --}}
@if($product)
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Product",
        "name": "{{ $product->name }}",
        "description": "{{ $product->short_description }}",
        "image": "{{ $product->primaryImage?->image_url ?? '' }}",
        "offers": {
            "@type": "Offer",
            "price": "{{ number_format($product->price, 2, '.', '') }}",
            "priceCurrency": "BRL"
        }
    }
    </script>
@endif
