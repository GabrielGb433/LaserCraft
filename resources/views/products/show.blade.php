<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $product->name }} | LaserCraft</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:300,400,500,600,700&display=swap" rel="stylesheet" />
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        .glass-effect {
            background: rgba(15, 15, 15, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(217, 119, 6, 0.2);
        }

        .transition-smooth {
            transition: all 0.3s ease;
        }
    </style>
</head>
<body class="bg-black text-gray-100">
    <!-- Navbar -->
    <nav class="glass-effect fixed w-full top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    <svg class="w-8 h-8 text-amber-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm3.5-9c.83 0 1.5-.67 1.5-1.5S16.33 8 15.5 8 14 8.67 14 9.5s.67 1.5 1.5 1.5zm-7 0c.83 0 1.5-.67 1.5-1.5S9.33 8 8.5 8 7 8.67 7 9.5 7.67 11 8.5 11zm3.5 6.5c2.33 0 4.31-1.46 5.11-3.5H6.89c.8 2.04 2.78 3.5 5.11 3.5z"/>
                    </svg>
                    <span class="text-xl font-bold bg-gradient-to-r from-amber-600 to-amber-500 bg-clip-text text-transparent">LaserCraft</span>
                </a>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="hover:text-amber-500 transition-smooth">Início</a>
                    <a href="{{ route('products.index') }}" class="hover:text-amber-500 transition-smooth">Catálogo</a>
                </div>

                <a href="https://wa.me/5551985450905" class="hidden md:block px-6 py-2 bg-gradient-to-r from-amber-600 to-amber-500 rounded-lg font-semibold hover:shadow-lg hover:shadow-amber-500/50 transition-smooth">
                    Contato
                </a>
            </div>
        </div>
    </nav>

    <!-- Product Detail -->
    <section class="pt-32 pb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-12">
                <!-- Images -->
                <div>
                    @if($product->primaryImage || $product->images->count() > 0)

                        @if($product->primaryImage)
                            <div class="aspect-square rounded-2xl overflow-hidden mb-4">
                                <img src="{{ $product->primaryImage->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                            </div>
                        @else
                            <div class="aspect-square rounded-2xl overflow-hidden mb-4">
                                <img src="{{ $product->images->first()->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                            </div>
                        @endif

                        @if($product->images->count() > 1)
                            <div class="grid grid-cols-4 gap-2">
                                @foreach($product->images->take(4) as $image)
                                    <div class="aspect-square rounded-lg overflow-hidden cursor-pointer hover:opacity-80 transition-smooth">
                                        <img src="{{ $image->image_url }}" alt="{{ $image->alt_text }}" class="w-full h-full object-cover">
                                    </div>
                                @endforeach
                            </div>
                        @endif

                    @endif
                </div>

                <!-- Info -->
                <div>
                    @if($product->category)
                        <span class="text-amber-500 font-semibold uppercase tracking-wider text-sm">{{ $product->category->name }}</span>
                    @endif
                    <h1 class="text-4xl md:text-5xl font-bold mb-4">{{ $product->name }}</h1>
                    <p class="text-2xl text-amber-500 font-bold mb-6">{{ $product->formatted_price }}</p>
                    
                    <p class="text-gray-300 mb-8 leading-relaxed">{{ $product->description }}</p>

                    <!-- Specifications -->
                    <div class="glass-effect p-6 rounded-xl mb-8">
                        <h3 class="text-lg font-bold mb-4">Especificações</h3>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="text-gray-400">Material:</span>
                                <span class="ml-2 font-semibold">{{ $product->material }}</span>
                            </div>
                            @if($product->height)
                            <div>
                                <span class="text-gray-400">Altura:</span>
                                <span class="ml-2 font-semibold">{{ $product->height }} cm</span>
                            </div>
                            @endif
                            @if($product->width)
                            <div>
                                <span class="text-gray-400">Largura:</span>
                                <span class="ml-2 font-semibold">{{ $product->width }} cm</span>
                            </div>
                            @endif
                            @if($product->thickness)
                            <div>
                                <span class="text-gray-400">Espessura:</span>
                                <span class="ml-2 font-semibold">{{ $product->thickness }} mm</span>
                            </div>
                            @endif
                            <div>
                                <span class="text-gray-400">Prazo de Produção:</span>
                                <span class="ml-2 font-semibold">{{ $product->production_time }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- CTA -->
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="https://wa.me/5551985450905?text=Olá, gostaria de saber mais sobre o produto: {{ $product->name }}" 
                            class="px-8 py-4 bg-gradient-to-r from-amber-600 to-amber-500 rounded-lg font-semibold text-black hover:shadow-lg hover:shadow-amber-500/50 transition-smooth text-center">
                            💬 Solicitar Orçamento
                        </a>
                        <a href="{{ route('products.index') }}" class="px-8 py-4 border border-amber-500 rounded-lg font-semibold hover:bg-amber-500/10 transition-smooth text-center">
                            Voltar ao Catálogo
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
    <section class="py-20 bg-gradient-to-br from-amber-900/10 to-black">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold mb-8">Produtos <span class="text-amber-500">Relacionados</span></h2>
            
            <div class="grid md:grid-cols-4 gap-6">
                @foreach($relatedProducts as $relatedProduct)
                    <div class="glass-effect rounded-xl overflow-hidden group">
                        @if($relatedProduct->primaryImage)
                            <div class="h-48 overflow-hidden">
                                <img src="{{ $relatedProduct->primaryImage->image_url }}" alt="{{ $relatedProduct->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-smooth">
                            </div>
                        @elseif($relatedProduct->images->count() > 0)
                            <div class="h-48 overflow-hidden">
                                <img src="{{ $relatedProduct->images->first()->image_url }}" alt="{{ $relatedProduct->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-smooth">
                            </div>
                        @else
                            <div class="h-48 bg-gradient-to-br from-amber-900 to-black flex items-center justify-center">
                                <svg class="w-16 h-16 text-amber-400 opacity-40" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                                </svg>
                            </div>
                        @endif
                        <div class="p-4">
                            <h3 class="font-bold mb-2">{{ $relatedProduct->name }}</h3>
                            <div class="flex justify-between items-center">
                                <span class="text-amber-500 font-bold">{{ $relatedProduct->formatted_price }}</span>
                                <a href="{{ route('products.show', $relatedProduct->slug) }}" class="w-8 h-8 rounded-full bg-amber-500 text-black flex items-center justify-center hover:bg-amber-400 transition-smooth text-sm">
                                    +
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Footer -->
    <footer class="glass-effect border-t border-amber-600/20 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <p class="text-gray-500 text-sm">
                    © 2024 LaserCraft. Todos os direitos reservados.
                </p>
            </div>
        </div>
    </footer>
</body>
</html>
