@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('subheading', 'Visão geral do catálogo LaserCraft')

@section('content')
<div class="space-y-6">
    
    <div>
        <h1 class="text-3xl font-bold" style="color: var(--color-text-primary);">
            Dashboard
        </h1>

        <p class="mt-2" style="color: var(--color-text-tertiary);">
            Visão geral do catálogo LaserCraft
        </p>
    </div>

    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-2xl border p-6 transition" 
             style="border-color: var(--color-border-primary); background-color: var(--color-bg-secondary);">
            <p class="text-sm" style="color: var(--color-text-tertiary);">
                Total de produtos
            </p>

            <h2 class="mt-4 text-4xl font-bold" style="color: var(--color-text-primary);">
                {{ $productsCount }}
            </h2>
        </div>

        <div class="rounded-2xl border p-6 transition" 
             style="border-color: var(--color-border-primary); background-color: var(--color-bg-secondary);">
            <p class="text-sm" style="color: var(--color-text-tertiary);">
                Categorias
            </p>

            <h2 class="mt-4 text-4xl font-bold" style="color: var(--color-text-primary);">
                {{ $categoriesCount }}
            </h2>
        </div>

        <div class="rounded-2xl border p-6 transition" 
             style="border-color: var(--color-border-primary); background-color: var(--color-bg-secondary);">
            <p class="text-sm" style="color: var(--color-text-tertiary);">
                Produtos destaque
            </p>

            <h2 class="mt-4 text-4xl font-bold" style="color: var(--color-text-primary);">
                {{ $featuredProductsCount }}
            </h2>
        </div>

        <div class="rounded-2xl border p-6 transition" 
             style="border-color: var(--color-border-primary); background-color: var(--color-bg-secondary);">
            <p class="text-sm" style="color: var(--color-text-tertiary);">
                Produtos ativos
            </p>

            <h2 class="mt-4 text-4xl font-bold" style="color: var(--color-text-primary);">
                {{ $activeProductsCount }}
            </h2>
        </div>

    </div>

</div>
@endsection