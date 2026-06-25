<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — LaserCraft</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen antialiased" style="background-color: var(--color-bg-primary); color: var(--color-text-primary);">
    <div class="theme-gradient-bg pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
        <div class="absolute -top-40 -right-40 h-96 w-96 rounded-full bg-amber-500/10 blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 h-96 w-96 rounded-full bg-amber-600/5 blur-3xl"></div>
    </div>

    <div class="relative mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <header class="mb-8 flex flex-col gap-4 border-b pb-6 sm:flex-row sm:items-center sm:justify-between" style="border-color: var(--color-border-primary);">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em]" style="color: var(--color-accent-light);">LaserCraft</p>
                <h1 class="mt-1 text-2xl font-semibold" style="color: var(--color-text-primary);">@yield('heading')</h1>
                @hasSection('subheading')
                    <p class="mt-1 text-sm" style="color: var(--color-text-tertiary);">@yield('subheading')</p>
                @endif
            </div>
            <nav class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.dashboard') }}"
                   class="rounded-lg px-3 py-2 text-sm transition"
                   style="
                     {{ request()->routeIs('admin.dashboard') ? 'background-color: var(--color-accent-bg-light); color: var(--color-accent-light);' : 'color: var(--color-text-tertiary);' }}
                   "
                   onmouseover="if (!this.classList.contains('active')) this.style.color = 'var(--color-text-primary)';"
                   onmouseout="if (!this.classList.contains('active')) this.style.color = 'var(--color-text-tertiary)';">
                    Dashboard
                </a>

                <a href="{{ route('admin.products.index') }}"
                   class="rounded-lg px-3 py-2 text-sm transition"
                   style="
                     {{ request()->routeIs('admin.products.*') ? 'background-color: var(--color-accent-bg-light); color: var(--color-accent-light);' : 'color: var(--color-text-tertiary);' }}
                   "
                   onmouseover="if (!this.classList.contains('active')) this.style.color = 'var(--color-text-primary)';"
                   onmouseout="if (!this.classList.contains('active')) this.style.color = 'var(--color-text-tertiary)';">
                    Produtos
                </a>

                <a href="{{ route('admin.categories.index') }}"
                   class="rounded-lg px-3 py-2 text-sm transition"
                   style="
                     {{ request()->routeIs('admin.categories.*') ? 'background-color: var(--color-accent-bg-light); color: var(--color-accent-light);' : 'color: var(--color-text-tertiary);' }}
                   "
                   onmouseover="if (!this.classList.contains('active')) this.style.color = 'var(--color-text-primary)';"
                   onmouseout="if (!this.classList.contains('active')) this.style.color = 'var(--color-text-tertiary)';">
                    Categorias
                </a>

                <div class="ml-2 border-l" style="border-color: var(--color-border-secondary); padding-left: 12px;">
                  @include('components.theme-toggle')
                </div>

                <form method="POST" action="{{ route('logout') }}" class="ml-2">
                    @csrf

                    <button type="submit"
                        class="rounded-lg border px-3 py-2 text-sm transition"
                        style="
                          border-color: var(--color-border-secondary);
                          color: var(--color-text-secondary);
                        "
                        onmouseover="this.style.borderColor = 'var(--color-accent-light)'; this.style.color = 'var(--color-accent-light)';"
                        onmouseout="this.style.borderColor = 'var(--color-border-secondary)'; this.style.color = 'var(--color-text-secondary)';">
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
