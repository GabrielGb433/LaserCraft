@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('subheading', 'Visão geral do catálogo LaserCraft')

@section('content')
<div class="space-y-6">
    
    <div>
        <h1 class="text-3xl font-bold text-white">
            Dashboard
        </h1>

        <p class="mt-2 text-zinc-400">
            Visão geral do catálogo LaserCraft
        </p>
    </div>

    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-6">
            <p class="text-sm text-zinc-400">
                Total de produtos
            </p>

            <h2 class="mt-4 text-4xl font-bold text-white">
                {{ $productsCount }}
            </h2>
        </div>

        <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-6">
            <p class="text-sm text-zinc-400">
                Categorias
            </p>

            <h2 class="mt-4 text-4xl font-bold text-white">
                {{ $categoriesCount }}
            </h2>
        </div>

        <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-6">
            <p class="text-sm text-zinc-400">
                Produtos destaque
            </p>

            <h2 class="mt-4 text-4xl font-bold text-white">
                {{ $featuredProductsCount }}
            </h2>
        </div>

        <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-6">
            <p class="text-sm text-zinc-400">
                Produtos ativos
            </p>

            <h2 class="mt-4 text-4xl font-bold text-white">
                {{ $activeProductsCount }}
            </h2>
        </div>

    </div>

</div>
@endsection