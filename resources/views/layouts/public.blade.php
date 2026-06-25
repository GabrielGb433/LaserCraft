<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'LaserCraft')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:300,400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        .glass-effect {
            background: var(--color-bg-secondary);
            backdrop-filter: blur(10px);
            border: 1px solid var(--color-border-primary);
        }

        .transition-smooth {
            transition: all 0.3s ease;
        }
    </style>

    @stack('styles')
</head>
<body class="overflow-x-hidden" style="background-color: var(--color-bg-primary); color: var(--color-text-primary);">
    <!-- Theme Gradient Background -->
    <div class="theme-gradient-bg pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
        <div class="absolute -top-40 -right-40 h-96 w-96 rounded-full bg-amber-500/10 blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 h-96 w-96 rounded-full bg-amber-600/5 blur-3xl"></div>
    </div>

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
                    <a href="{{ route('home') }}" class="hover:text-amber-500 transition-smooth {{ request()->routeIs('home') ? 'text-amber-500' : '' }}">Início</a>
                    <a href="{{ route('home') }}#categorias" class="hover:text-amber-500 transition-smooth">Categorias</a>
                    <a href="{{ route('products.index') }}" class="hover:text-amber-500 transition-smooth {{ request()->routeIs('products.*') ? 'text-amber-500 font-semibold' : '' }}">Produtos</a>
                    <a href="{{ route('home') }}#sobre" class="hover:text-amber-500 transition-smooth">Sobre</a>
                </div>

                <!-- Theme Toggle -->
                <div class="ml-4">
                    <x-theme-toggle />
                </div>

                <x-public-contact-buttons />

                <button class="md:hidden text-amber-500" aria-label="Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
    </nav>

    <main class="pt-20 min-h-screen">
        @yield('content')
    </main>

    <footer class="glass-effect border-t border-amber-600/20 py-16 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-12 mb-12">
                <div>
                    <h3 class="text-xl font-bold mb-4">LaserCraft</h3>
                    <p class="text-sm" style="color: var(--color-text-tertiary);">
                        Transformando criatividade em realidade com tecnologia laser de ponta.
                    </p>
                </div>

                <div>
                    <h4 class="font-semibold mb-4">Navegação</h4>
                    <ul class="space-y-2 text-sm" style="color: var(--color-text-tertiary);">
                        <li><a href="{{ route('home') }}" class="hover:text-amber-500 transition-smooth">Início</a></li>
                        <li><a href="{{ route('home') }}#categorias" class="hover:text-amber-500 transition-smooth">Categorias</a></li>
                        <li><a href="{{ route('products.index') }}" class="hover:text-amber-500 transition-smooth">Produtos</a></li>
                        <li><a href="{{ route('home') }}#sobre" class="hover:text-amber-500 transition-smooth">Sobre</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-semibold mb-4">Contato</h4>
                    <ul class="space-y-2 text-sm" style="color: var(--color-text-tertiary);">
                        <li class="hover:text-amber-500 transition-smooth">📧 gabriel_gbatista@hotmail.com</li>
                        <li class="hover:text-amber-500 transition-smooth">📱 51 985450905</li>
                        <li class="hover:text-amber-500 transition-smooth">📍 Porto Alegre, RS</li>
                    </ul>
                </div>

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

    @stack('scripts')
</body>
</html>
