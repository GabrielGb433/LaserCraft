<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Catálogo | LaserCraft</title>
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

        .hover-lift {
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .hover-lift:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(217, 119, 6, 0.2);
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
                    <a href="{{ route('products.index') }}" class="text-amber-500 font-semibold">Catálogo</a>
                </div>

                <a href="https://wa.me/5551985450905" class="hidden md:block px-6 py-2 bg-gradient-to-r from-amber-600 to-amber-500 rounded-lg font-semibold hover:shadow-lg hover:shadow-amber-500/50 transition-smooth">
                    Contato
                </a>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <section class="pt-32 pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                Nosso <span class="text-amber-500">Catálogo</span>
            </h1>
            <p class="text-gray-400 text-lg mb-8">Explore todos os nossos produtos premium</p>

            <!-- Filters -->
            <div class="glass-effect p-6 rounded-xl">
                <form action="{{ route('products.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                    <input type="text" name="search" placeholder="Buscar produtos..." value="{{ request('search') }}" 
                        class="flex-1 bg-black/50 border border-amber-600/30 rounded-lg px-4 py-3 focus:outline-none focus:border-amber-500">
                    
                    <select name="category" class="bg-black/50 border border-amber-600/30 rounded-lg px-4 py-3 focus:outline-none focus:border-amber-500">
                        <option value="">Todas as Categorias</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="px-6 py-3 bg-gradient-to-r from-amber-600 to-amber-500 rounded-lg font-semibold text-black hover:shadow-lg hover:shadow-amber-500/50 transition-smooth">
                        Filtrar
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Products Grid -->
    <section class="pb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-6">
                @forelse($products as $product)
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
                            <div class="h-64 bg-gradient-to-br from-amber-900 to-black flex items-center justify-center">
                                <svg class="w-24 h-24 text-amber-400 opacity-40" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                                </svg>
                            </div>
                        @endif
                        <div class="p-6">
                            @if($product->category)
                                <span class="text-xs text-amber-500 font-semibold uppercase tracking-wider">{{ $product->category->name }}</span>
                            @endif
                            <h3 class="text-xl font-bold mb-2">{{ $product->name }}</h3>
                            <p class="text-gray-400 text-sm mb-4">{{ $product->short_description ?? 'Produto premium cortado a laser' }}</p>
                            <div class="flex justify-between items-center">
                                <span class="text-amber-500 font-bold">{{ $product->formatted_price }}</span>
                                <a href="{{ route('products.show', $product->slug) }}" class="w-10 h-10 rounded-full bg-amber-500 text-black flex items-center justify-center hover:bg-amber-400 transition-smooth">
                                    +
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-4 text-center text-gray-400 py-12">
                        <p>Nenhum produto encontrado.</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($products->hasPages())
                <div class="mt-12 flex justify-center">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </section>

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
