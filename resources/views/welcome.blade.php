<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LaserCraft | Produtos Cortados a Laser Premium</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:300,400,500,600,700&display=swap" rel="stylesheet" />
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes pulse-gold {
            0%, 100% {
                box-shadow: 0 0 0 0 rgba(217, 119, 6, 0.7);
            }
            50% {
                box-shadow: 0 0 0 10px rgba(217, 119, 6, 0);
            }
        }

        @keyframes glow {
            0%, 100% {
                text-shadow: 0 0 10px rgba(34, 197, 94, 0.5);
            }
            50% {
                text-shadow: 0 0 20px rgba(34, 197, 94, 0.8);
            }
        }

        .animate-fade-in-down {
            animation: fadeInDown 1s ease-out;
        }

        .animate-fade-in-up {
            animation: fadeInUp 1s ease-out;
        }

        .animate-slide-in-left {
            animation: slideInLeft 1s ease-out;
        }

        .animate-slide-in-right {
            animation: slideInRight 1s ease-out;
        }

        .animate-pulse-gold {
            animation: pulse-gold 2s infinite;
        }

        .animate-glow {
            animation: glow 2s ease-in-out infinite;
        }

        .glass-effect {
            background: var(--color-bg-secondary);
            backdrop-filter: blur(10px);
            border: 1px solid var(--color-border-primary);
        }

        .gradient-gold {
            background: linear-gradient(135deg, var(--color-accent-bg-light) 0%, var(--color-accent-bg) 100%);
        }

        .neon-text-green {
            color: #22c55e;
        }

        .wood-texture {
            background: linear-gradient(135deg, var(--color-accent-dark) 0%, var(--color-accent-primary) 50%, var(--color-accent-dark) 100%);
        }

        .hover-lift {
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .hover-lift:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px var(--color-accent-bg-light);
        }

        .transition-smooth {
            transition: all 0.3s ease;
        }

        /* Carousel Styles */
        .carousel-slide {
            position: absolute;
            inset: 0;
        }

        .carousel-indicator {
            cursor: pointer;
        }

        .carousel-indicator:hover {
            transform: scale(1.1);
        }

        .carousel-indicator.active {
            background-color: var(--color-accent-light);
            width: 1.5rem;
        }
    </style>
</head>
<body class="overflow-x-hidden" style="background-color: var(--color-bg-primary); color: var(--color-text-primary);">
    <!-- Theme Gradient Background -->
    <div class="theme-gradient-bg pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
        <div class="absolute -top-40 -right-40 h-96 w-96 rounded-full bg-amber-500/10 blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 h-96 w-96 rounded-full bg-amber-600/5 blur-3xl"></div>
    </div>

    <!-- Navbar -->
    <nav class="glass-effect fixed w-full top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex items-center space-x-2 animate-fade-in-down">
                    <svg class="w-8 h-8 text-amber-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm3.5-9c.83 0 1.5-.67 1.5-1.5S16.33 8 15.5 8 14 8.67 14 9.5s.67 1.5 1.5 1.5zm-7 0c.83 0 1.5-.67 1.5-1.5S9.33 8 8.5 8 7 8.67 7 9.5 7.67 11 8.5 11zm3.5 6.5c2.33 0 4.31-1.46 5.11-3.5H6.89c.8 2.04 2.78 3.5 5.11 3.5z"/>
                    </svg>
                    <span class="text-xl font-bold bg-gradient-to-r from-amber-600 to-amber-500 bg-clip-text text-transparent">LaserCraft</span>
                </div>

                <!-- Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#hero" class="hover:text-amber-500 transition-smooth">Início</a>
                    <a href="#categorias" class="hover:text-amber-500 transition-smooth">Categorias</a>
                    <a href="#produtos" class="hover:text-amber-500 transition-smooth">Produtos</a>
                    <a href="#sobre" class="hover:text-amber-500 transition-smooth">Sobre</a>
                </div>

                <!-- Theme Toggle -->
                <div class="ml-4">
                    <x-theme-toggle />
                </div>

                <!-- Contato -->
                <x-public-contact-buttons />

                <!-- Mobile Menu Button -->
                <button class="md:hidden text-amber-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="hero" class="relative min-h-screen flex items-center justify-center pt-20 overflow-hidden">
        <!-- Background pattern -->
        <div class="absolute inset-0 opacity-20">
            <div class="absolute top-20 left-10 w-72 h-72 bg-amber-900 rounded-full mix-blend-multiply filter blur-3xl"></div>
            <div class="absolute top-40 right-10 w-72 h-72 bg-amber-800 rounded-full mix-blend-multiply filter blur-3xl"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div class="animate-slide-in-left">
                    <h1 class="text-5xl md:text-6xl font-bold mb-6 leading-tight">
                        Criatividade <span class="text-amber-500">Cortada a Laser</span>
                    </h1>
                    <p class="text-lg mb-8 leading-relaxed" style="color: var(--color-text-secondary);">
                        Transformamos suas ideias em produtos únicos e personalizados. Precisão artesanal com tecnologia de ponta.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="https://wa.me/5551985450905" target="_blank" class="px-8 py-4 bg-gradient-to-r from-amber-600 to-amber-500 rounded-lg font-semibold text-black hover:shadow-lg hover:shadow-amber-500/50 transition-smooth text-center">
                            💬 Solicite um Orçamento
                        </a>
                        <a href="{{ route('products.index') }}" class="px-8 py-4 border border-amber-500 rounded-lg font-semibold hover:bg-amber-500/10 transition-smooth text-center">
                            Ver Produtos
                        </a>
                    </div>

                    <div class="flex gap-8 mt-12 text-sm">
                        <div>
                            <div class="text-2xl font-bold text-amber-500">100+</div>
                            <div style="color: var(--color-text-tertiary);">Projetos Realizados</div>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-amber-500">99%</div>
                            <div style="color: var(--color-text-tertiary);">Satisfação</div>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-amber-500">Até 8h</div>
                            <div style="color: var(--color-text-tertiary);">Resposta Rápida</div>
                        </div>
                    </div>
                </div>

                <!-- Right Visual - Hero Product Carousel -->
                <div class="relative animate-slide-in-right">
                    @if($heroProducts && $heroProducts->count() > 0)
                        <div class="hero-carousel relative" data-carousel-count="{{ $heroProducts->count() }}">
                            <!-- Carousel Slides -->
                            <div class="carousel-slides relative w-full h-96 rounded-2xl overflow-hidden">
                                @foreach($heroProducts as $index => $product)
                                    <div class="carousel-slide absolute inset-0 transition-opacity duration-500 ease-in-out {{ $index === 0 ? 'opacity-100' : 'opacity-0' }}" data-slide="{{ $index }}">
                                        <a href="{{ route('products.show', $product->slug) }}" class="block h-full">
                                            @if($product->primaryImage)
                                                <div class="w-full h-full">
                                                    <img src="{{ $product->primaryImage->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                                </div>
                                            @elseif($product->images->count() > 0)
                                                <div class="w-full h-full">
                                                    <img src="{{ $product->images->first()->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                                </div>
                                            @else
                                                <div class="w-full h-full wood-texture flex items-center justify-center">
                                                    <div class="text-center">
                                                        <svg class="w-32 h-32 mx-auto text-amber-400 opacity-80" fill="currentColor" viewBox="0 0 24 24">
                                                            <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                                                        </svg>
                                                        <p class="text-amber-200 mt-4 text-sm">Laser Cutting Precision</p>
                                                    </div>
                                                </div>
                                            @endif
                                            <!-- Product Info Overlay -->
                                            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-4">
                                                <h3 class="text-xl font-bold text-amber-500">{{ $product->name }}</h3>
                                                <p class="text-amber-400">{{ $product->formatted_price }}</p>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Carousel Indicators -->
                            @if($heroProducts->count() > 1)
                                <div class="carousel-indicators flex justify-center gap-2 mt-4">
                                    @foreach($heroProducts as $index => $product)
                                        <button type="button" 
                                                class="carousel-indicator w-3 h-3 rounded-full transition-all duration-300 {{ $index === 0 ? 'bg-amber-500 w-6' : 'bg-gray-500 hover:bg-amber-400' }}" 
                                                data-slide="{{ $index }}"
                                                aria-label="Slide {{ $index + 1 }}">
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="w-full h-96 wood-texture rounded-2xl opacity-80 flex items-center justify-center overflow-hidden">
                            <div class="text-center">
                                <svg class="w-32 h-32 mx-auto text-amber-400 opacity-80" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                                </svg>
                                <p class="text-amber-200 mt-4 text-sm">Laser Cutting Precision</p>
                            </div>
                        </div>
                    @endif
                    
                    <!-- Floating Elements -->
                    <div class="absolute -top-4 -right-4 w-20 h-20 border-2 border-amber-500 rounded-lg opacity-30 animate-pulse"></div>
                    <div class="absolute -bottom-4 -left-4 w-32 h-32 border-2 border-amber-600 rounded-full opacity-20 animate-pulse"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categorias Section -->
    <section id="categorias" class="py-20 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 animate-fade-in-up">
                <h2 class="text-4xl md:text-5xl font-bold mb-4">
                    Nossas <span class="text-amber-500">Categorias</span>
                </h2>
                <p class="text-lg" style="color: var(--color-text-tertiary);">Explore produtos em diferentes áreas</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                @forelse($categories as $category)
                    <div class="hover-lift glass-effect p-8 rounded-xl border group" style="border-color: var(--color-accent-bg-light);">
                        @if($category->image)
                            <div class="w-16 h-16 mb-4 rounded-lg overflow-hidden">
                                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                            </div>
                        @else
                            <div class="text-5xl mb-4">🎨</div>
                        @endif
                        <h3 class="text-2xl font-bold mb-2">{{ $category->name }}</h3>
                        <p class="mb-6" style="color: var(--color-text-tertiary);">{{ $category->description ?? 'Explore nossos produtos nesta categoria' }}</p>
                        <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="font-semibold transition-smooth" style="color: var(--color-accent-light);" onmouseover="this.style.color = 'var(--color-accent-primary)'" onmouseout="this.style.color = 'var(--color-accent-light)'">
                            Explorar →
                        </a>
                    </div>
                @empty
                    <div class="col-span-3 text-center" style="color: var(--color-text-tertiary);">
                        <p>Nenhuma categoria disponível no momento.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Produtos Destaque -->
    <section id="produtos" class="py-20 relative gradient-gold rounded-3xl mx-4 md:mx-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 animate-fade-in-up">
                <h2 class="text-4xl md:text-5xl font-bold mb-4">
                    Produtos em <span class="text-amber-500">Destaque</span>
                </h2>
                <p class="text-lg" style="color: var(--color-text-tertiary);">Conheça nossas criações mais populares</p>
            </div>

            <div class="grid md:grid-cols-4 gap-6">
                @forelse($featuredProducts as $product)
                    <div class="hover-lift glass-effect rounded-xl overflow-hidden group">
                        @if($product->primaryImage)
                            <div class="h-64 overflow-hidden">
                                <img src="{{ $product->primaryImage->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-smooth">
                            </div>
                        @elseif($product->images->count() > 0)
                            <div class="h-64 overflow-hidden">
                                <img src="{{ $product->images->first()->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-smooth">
                            </div>
                        @else
                            <div class="h-64 bg-gradient-to-br from-amber-900 to-black flex items-center justify-center overflow-hidden">
                                <svg class="w-24 h-24 text-amber-400 opacity-40 group-hover:opacity-60 transition-smooth" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                                </svg>
                            </div>
                        @endif
                        <div class="p-6">
                            @if($product->category)
                                <span class="text-xs text-amber-500 font-semibold uppercase tracking-wider">{{ $product->category->name }}</span>
                            @endif
                            <h3 class="text-xl font-bold mb-2">{{ $product->name }}</h3>
                            <p class="text-sm mb-4" style="color: var(--color-text-tertiary);">{{ $product->short_description ?? 'Produto premium cortado a laser' }}</p>
                            <div class="flex justify-between items-center">
                                <span class="text-amber-500 font-bold">{{ $product->formatted_price }}</span>
                                <a href="{{ route('products.show', $product->slug) }}" class="w-10 h-10 rounded-full bg-amber-500 text-black flex items-center justify-center hover:bg-amber-400 transition-smooth">
                                    +
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-4 text-center" style="color: var(--color-text-tertiary);">
                        <p>Nenhum produto disponível no momento.</p>
                    </div>
                @endforelse
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('products.index') }}" class="inline-block px-8 py-3 border border-amber-500 rounded-lg font-semibold hover:bg-amber-500/10 transition-smooth">
                    Ver Catálogo Completo
                </a>
            </div>
        </div>
    </section>

    <!-- Seção Sobre -->
    <section id="sobre" class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <!-- Imagem -->
                <div class="animate-slide-in-left">
                    <div class="w-full h-96 wood-texture rounded-2xl flex items-center justify-center">
                        <svg class="w-40 h-40 text-amber-400 opacity-60" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm3.5-9c.83 0 1.5-.67 1.5-1.5S15.33 8 14.5 8 13 8.67 13 9.5s.67 1.5 1.5 1.5zm-7 0c.83 0 1.5-.67 1.5-1.5S8.33 8 7.5 8 6 8.67 6 9.5 6.67 11 7.5 11zm3.5 6.5c2.33 0 4.31-1.46 5.11-3.5H6.89c.8 2.04 2.78 3.5 5.11 3.5z"/>
                        </svg>
                    </div>
                </div>

                <!-- Conteúdo -->
                <div class="animate-slide-in-right">
                    <h2 class="text-4xl md:text-5xl font-bold mb-6">
                        Por que escolher <span class="text-amber-500">LaserCraft</span>?
                    </h2>
                    
                    <p class="text-lg mb-8" style="color: var(--color-text-secondary);">
                        Combinamos a precisão da tecnologia laser com o toque artesanal que faz a diferença. Cada projeto é único, personalizado e feito com paixão.
                    </p>

                    <ul class="space-y-4 mb-8">
                        <li class="flex items-start space-x-4">
                            <span class="text-amber-500 font-bold text-xl">✓</span>
                            <div>
                                <h4 class="font-bold mb-1">Precisão Milimétrica</h4>
                                <p class="text-sm" style="color: var(--color-text-tertiary);">Equipamento laser de última geração</p>
                            </div>
                        </li>
                        <li class="flex items-start space-x-4">
                            <span class="text-amber-500 font-bold text-xl">✓</span>
                            <div>
                                <h4 class="font-bold mb-1">Materiais Premium</h4>
                                <p class="text-sm" style="color: var(--color-text-tertiary);">Selecionamos os melhores fornecedores</p>
                            </div>
                        </li>
                        <li class="flex items-start space-x-4">
                            <span class="text-amber-500 font-bold text-xl">✓</span>
                            <div>
                                <h4 class="font-bold mb-1">Personalização Total</h4>
                                <p class="text-sm" style="color: var(--color-text-tertiary);">Sem limites para sua criatividade</p>
                            </div>
                        </li>
                        <li class="flex items-start space-x-4">
                            <span class="text-amber-500 font-bold text-xl">✓</span>
                            <div>
                                <h4 class="font-bold mb-1">Suporte Dedicado</h4>
                                <p class="text-sm" style="color: var(--color-text-tertiary);">Acompanhamento desde o briefing até entrega</p>
                            </div>
                        </li>
                    </ul>

                    <a href="https://wa.me/5551985450905" target="_blank" class="inline-block px-8 py-4 bg-gradient-to-r from-amber-600 to-amber-500 rounded-lg font-semibold text-black hover:shadow-lg hover:shadow-amber-500/50 transition-smooth">
                        Comece seu Projeto Agora
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA WhatsApp Flutuante -->
    <a href="https://wa.me/5551985450905" class="fixed bottom-8 right-8 w-16 h-16 bg-gradient-to-r from-green-500 to-green-600 rounded-full flex items-center justify-center text-white shadow-lg hover:shadow-xl hover:shadow-green-500/50 animate-bounce transition-smooth z-40">
        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.67-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.076 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421-7.403h-.004c-1.052 0-2.069.338-2.954.967l-.21.13-2.144-.547.502 2.087.13.21a4.915 4.915 0 00-.727 2.387c0 2.744 2.236 4.979 4.979 4.979 1.331 0 2.587-.545 3.53-1.529 1.01-1.02 1.559-2.37 1.559-3.79 0-2.744-2.236-4.979-4.979-4.979m4.979-1.474c-3.505 0-6.362 2.856-6.362 6.361 0 1.52.617 2.975 1.716 4.074 1.099 1.099 2.554 1.715 4.074 1.715 3.505 0 6.362-2.856 6.362-6.361 0-3.505-2.856-6.362-6.362-6.362"/>
        </svg>
    </a>

    <!-- Footer -->
    <footer class="glass-effect border-t border-amber-600/20 py-16 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-12 mb-12">
                <!-- Sobre -->
                <div>
                    <h3 class="text-xl font-bold mb-4">LaserCraft</h3>
                    <p class="text-sm" style="color: var(--color-text-tertiary);">
                        Transformando criatividade em realidade com tecnologia laser de ponta.
                    </p>
                </div>

                <!-- Links -->
                <div>
                    <h4 class="font-semibold mb-4">Navegação</h4>
                    <ul class="space-y-2 text-sm" style="color: var(--color-text-tertiary);">
                        <li><a href="#" class="hover:text-amber-500 transition-smooth">Início</a></li>
                        <li><a href="#categorias" class="hover:text-amber-500 transition-smooth">Categorias</a></li>
                        <li><a href="#produtos" class="hover:text-amber-500 transition-smooth">Produtos</a></li>
                        <li><a href="#sobre" class="hover:text-amber-500 transition-smooth">Sobre</a></li>
                    </ul>
                </div>

                <!-- Contato -->
                <div>
                    <h4 class="font-semibold mb-4">Contato</h4>
                    <ul class="space-y-2 text-sm" style="color: var(--color-text-tertiary);">
                        <li class="hover:text-amber-500 transition-smooth">📧 gabriel_gbatista@hotmail.com</li>
                        <li class="hover:text-amber-500 transition-smooth">📱 51 985450905</li>
                        <li class="hover:text-amber-500 transition-smooth">📍 Porto Alegre, RS</li>
                    </ul>
                </div>

                <!-- Social -->
                <div>
                    <h4 class="font-semibold mb-4">Redes Sociais</h4>
                    <div class="flex space-x-4">
                        <a href="https://www.facebook.com/gabriel.batista" class="w-10 h-10 rounded-lg glass-effect flex items-center justify-center transition-smooth border" style="border-color: var(--color-border-secondary);" onmouseover="this.style.borderColor = 'var(--color-accent-light)'" onmouseout="this.style.borderColor = 'var(--color-border-secondary)'">
                            f
                        </a>
                        <a href="#" class="w-10 h-10 rounded-lg glass-effect flex items-center justify-center transition-smooth border" style="border-color: var(--color-border-secondary);" onmouseover="this.style.borderColor = 'var(--color-accent-light)'" onmouseout="this.style.borderColor = 'var(--color-border-secondary)'">
                            📷
                        </a>
                        <a href="#" class="w-10 h-10 rounded-lg glass-effect flex items-center justify-center transition-smooth border" style="border-color: var(--color-border-secondary);" onmouseover="this.style.borderColor = 'var(--color-accent-light)'" onmouseout="this.style.borderColor = 'var(--color-border-secondary)'">
                            𝕏
                        </a>
                    </div>
                </div>
            </div>

            <!-- Bottom -->
            <div class="border-t border-amber-600/20 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-sm" style="color: var(--color-text-quaternary);">
                    © 2026 LaserCraft. Todos os direitos reservados.
                </p>
                <div class="flex space-x-6 mt-4 md:mt-0 text-sm" style="color: var(--color-text-quaternary);">
                    <a href="#" class="hover:text-amber-500 transition-smooth">Privacidade</a>
                    <a href="#" class="hover:text-amber-500 transition-smooth">Termos</a>
                    <a href="#" class="hover:text-amber-500 transition-smooth">Cookie</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        // Navbar bg on scroll
        const navbar = document.querySelector('nav');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.style.backgroundColor = 'var(--color-bg-secondary)';
            } else {
                navbar.style.backgroundColor = 'var(--color-bg-secondary)';
            }
        });

        // Observer para animações ao scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        document.querySelectorAll('section').forEach(section => {
            observer.observe(section);
        });

        // Hero Carousel Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const carousel = document.querySelector('.hero-carousel');
            if (!carousel) return;

            const slides = carousel.querySelectorAll('.carousel-slide');
            const indicators = carousel.querySelectorAll('.carousel-indicator');
            const slideCount = parseInt(carousel.dataset.carouselCount);

            // Don't start carousel if there's only one slide
            if (slideCount <= 1) return;

            let currentSlide = 0;
            let autoRotateInterval;

            function goToSlide(index) {
                // Remove active class from current slide and indicator
                slides[currentSlide].classList.remove('opacity-100');
                slides[currentSlide].classList.add('opacity-0');
                indicators[currentSlide].classList.remove('bg-amber-500', 'w-6');
                indicators[currentSlide].classList.add('bg-gray-500');

                // Update current slide
                currentSlide = index;

                // Add active class to new slide and indicator
                slides[currentSlide].classList.remove('opacity-0');
                slides[currentSlide].classList.add('opacity-100');
                indicators[currentSlide].classList.remove('bg-gray-500');
                indicators[currentSlide].classList.add('bg-amber-500', 'w-6');
            }

            function nextSlide() {
                const nextIndex = (currentSlide + 1) % slideCount;
                goToSlide(nextIndex);
            }

            function startAutoRotate() {
                autoRotateInterval = setInterval(nextSlide, 5000);
            }

            function stopAutoRotate() {
                clearInterval(autoRotateInterval);
            }

            // Add click handlers to indicators
            indicators.forEach((indicator, index) => {
                indicator.addEventListener('click', () => {
                    stopAutoRotate();
                    goToSlide(index);
                    startAutoRotate();
                });
            });

            // Start auto-rotation
            startAutoRotate();

            // Pause on hover
            carousel.addEventListener('mouseenter', stopAutoRotate);
            carousel.addEventListener('mouseleave', startAutoRotate);
        });
    </script>
</body>
</html>