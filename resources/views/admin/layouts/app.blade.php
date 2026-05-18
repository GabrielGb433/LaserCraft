<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — LaserCraft</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-zinc-950 text-zinc-100 antialiased">
    <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
        <div class="absolute -top-40 -right-40 h-96 w-96 rounded-full bg-amber-500/10 blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 h-96 w-96 rounded-full bg-amber-600/5 blur-3xl"></div>
    </div>

    <div class="relative mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <header class="mb-8 flex flex-col gap-4 border-b border-zinc-800/80 pb-6 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-amber-500/90">LaserCraft</p>
                <h1 class="mt-1 text-2xl font-semibold text-white">@yield('heading')</h1>
                @hasSection('subheading')
                    <p class="mt-1 text-sm text-zinc-400">@yield('subheading')</p>
                @endif
            </div>
            <nav class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.dashboard') }}"
                class="rounded-lg px-3 py-2 text-sm {{ request()->routeIs('admin.dashboard') ? 'bg-amber-500/20 text-amber-400' : 'text-zinc-400 hover:text-white' }}">
                    Dashboard
                </a>

                <a href="{{ route('admin.products.index') }}"
                class="rounded-lg px-3 py-2 text-sm {{ request()->routeIs('admin.products.*') ? 'bg-amber-500/20 text-amber-400' : 'text-zinc-400 hover:text-white' }}">
                    Produtos
                </a>

                <a href="{{ route('admin.categories.index') }}"
                class="rounded-lg px-3 py-2 text-sm {{ request()->routeIs('admin.categories.*') ? 'bg-amber-500/20 text-amber-400' : 'text-zinc-400 hover:text-white' }}">
                    Categorias
                </a>

                <form method="POST" action="{{ route('logout') }}" class="ml-2">
                    @csrf

                    <button type="submit"
                        class="rounded-lg border border-zinc-700 px-3 py-2 text-sm text-zinc-300 hover:border-amber-500/40 hover:text-amber-400">
                        Sair
                    </button>
                </form>
            </nav>
        </header>

        @include('admin.partials.flash')

        @yield('content')
    </div>
</body>
</html>
