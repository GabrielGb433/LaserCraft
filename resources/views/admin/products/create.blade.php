@extends('admin.layouts.app')

@section('title', 'Novo Produto')
@section('heading', 'Novo Produto')
@section('subheading', 'Adicione um novo produto ao catálogo')

@section('content')

<form
    method="POST"
    action="{{ route('admin.products.store') }}"
    enctype="multipart/form-data"
    class="space-y-6"
>

@csrf

<!-- Basic Information -->
<div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-6">

    <h3 class="text-lg font-semibold text-white mb-6">Informações Básicas</h3>

    <div class="grid gap-6 md:grid-cols-2">

        <div>
            <label class="mb-2 block text-sm text-zinc-300">
                Nome do Produto *
            </label>
            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-white focus:border-amber-500 focus:outline-none"
                required
            >
            @error('name')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm text-zinc-300">
                Slug
            </label>
            <input
                type="text"
                name="slug"
                value="{{ old('slug') }}"
                class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-white focus:border-amber-500 focus:outline-none"
                placeholder="Deixe em branco para gerar automaticamente"
            >
            @error('slug')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm text-zinc-300">
                Categoria *
            </label>
            <select
                name="category_id"
                class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-white focus:border-amber-500 focus:outline-none"
                required
            >
                <option value="">Selecione uma categoria</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm text-zinc-300">
                Preço (R$) *
            </label>
            <input
                type="number"
                step="0.01"
                min="0"
                name="price"
                value="{{ old('price') }}"
                class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-white focus:border-amber-500 focus:outline-none"
                required
            >
            @error('price')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="md:col-span-2">
            <label class="mb-2 block text-sm text-zinc-300">
                Descrição Curta
            </label>
            <textarea
                name="short_description"
                rows="3"
                class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-white focus:border-amber-500 focus:outline-none"
                placeholder="Breve descrição para listagens"
            >{{ old('short_description') }}</textarea>
            @error('short_description')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="md:col-span-2">
            <label class="mb-2 block text-sm text-zinc-300">
                Descrição Completa
            </label>
            <textarea
                name="description"
                rows="6"
                class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-white focus:border-amber-500 focus:outline-none"
                placeholder="Descrição detalhada do produto"
            >{{ old('description') }}</textarea>
            @error('description')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

    </div>

</div>

<!-- Specifications -->
<div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-6">

    <h3 class="text-lg font-semibold text-white mb-6">Especificações</h3>

    <div class="grid gap-6 md:grid-cols-4">

        <div>
            <label class="mb-2 block text-sm text-zinc-300">
                Material
            </label>
            <input
                type="text"
                name="material"
                value="{{ old('material') }}"
                class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-white focus:border-amber-500 focus:outline-none"
                placeholder="Ex: MDF, Acrílico"
            >
            @error('material')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm text-zinc-300">
                Altura (cm)
            </label>
            <input
                type="number"
                step="0.1"
                min="0"
                name="height"
                value="{{ old('height') }}"
                class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-white focus:border-amber-500 focus:outline-none"
            >
            @error('height')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm text-zinc-300">
                Largura (cm)
            </label>
            <input
                type="number"
                step="0.1"
                min="0"
                name="width"
                value="{{ old('width') }}"
                class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-white focus:border-amber-500 focus:outline-none"
            >
            @error('width')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm text-zinc-300">
                Espessura (cm)
            </label>
            <input
                type="number"
                step="0.1"
                min="0"
                name="thickness"
                value="{{ old('thickness') }}"
                class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-white focus:border-amber-500 focus:outline-none"
            >
            @error('thickness')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm text-zinc-300">
                Dias de Produção
            </label>
            <input
                type="number"
                min="1"
                name="production_days"
                value="{{ old('production_days') }}"
                class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-white focus:border-amber-500 focus:outline-none"
                placeholder="Ex: 7"
            >
            @error('production_days')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

    </div>

</div>

<!-- Status and Flags -->
<div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-6">

    <h3 class="text-lg font-semibold text-white mb-6">Status e Destaques</h3>

    <div class="flex flex-wrap gap-6">

        <label class="flex items-center gap-3 cursor-pointer">
            <input
                type="checkbox"
                name="active"
                value="1"
                {{ old('active') ? 'checked' : '' }}
                class="w-5 h-5 rounded border-zinc-700 bg-zinc-950 text-amber-500 focus:ring-amber-500"
            >
            <span class="text-sm text-zinc-300">Produto Ativo</span>
        </label>

        <label class="flex items-center gap-3 cursor-pointer">
            <input
                type="checkbox"
                name="is_featured"
                value="1"
                {{ old('is_featured') ? 'checked' : '' }}
                class="w-5 h-5 rounded border-zinc-700 bg-zinc-950 text-amber-500 focus:ring-amber-500"
            >
            <span class="text-sm text-zinc-300">Produto em Destaque</span>
        </label>

        <label class="flex items-center gap-3 cursor-pointer">
            <input
                type="checkbox"
                name="is_best_seller"
                value="1"
                {{ old('is_best_seller') ? 'checked' : '' }}
                class="w-5 h-5 rounded border-zinc-700 bg-zinc-950 text-amber-500 focus:ring-amber-500"
            >
            <span class="text-sm text-zinc-300">Mais Vendido</span>
        </label>

    </div>

</div>

<!-- Images -->
<div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-6">

    <h3 class="text-lg font-semibold text-white mb-6">Imagens</h3>

    <div>
        <label class="mb-3 block text-sm text-zinc-300">Carregar Imagens</label>
        <input
            type="file"
            name="images[]"
            multiple
            accept="image/jpeg,image/png,image/jpg,image/webp"
            class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-white focus:border-amber-500 focus:outline-none"
        >
        <p class="mt-2 text-xs text-zinc-500">Formatos aceitos: JPEG, PNG, JPG, WEBP (máx. 5MB por imagem)</p>
        @error('images')
            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
        @enderror
    </div>

    <div class="mt-4">
        <label class="mb-3 block text-sm text-zinc-300">Imagem Principal</label>
        <select
            name="primary_image"
            class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-white focus:border-amber-500 focus:outline-none"
        >
            <option value="">Primeira imagem será principal</option>
        </select>
        <p class="mt-2 text-xs text-zinc-500">Selecione qual imagem será a principal (após upload)</p>
    </div>

</div>

<!-- SEO -->
<div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-6">

    <h3 class="text-lg font-semibold text-white mb-6">SEO</h3>

    <div class="grid gap-6 md:grid-cols-1">

        <div>
            <label class="mb-2 block text-sm text-zinc-300">
                Título SEO
            </label>
            <input
                type="text"
                name="seo_title"
                value="{{ old('seo_title') }}"
                class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-white focus:border-amber-500 focus:outline-none"
                placeholder="Título para mecanismos de busca"
            >
            @error('seo_title')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm text-zinc-300">
                Descrição SEO
            </label>
            <textarea
                name="seo_description"
                rows="3"
                class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-white focus:border-amber-500 focus:outline-none"
                placeholder="Descrição para mecanismos de busca"
            >{{ old('seo_description') }}</textarea>
            @error('seo_description')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm text-zinc-300">
                Palavras-chave SEO
            </label>
            <input
                type="text"
                name="seo_keywords"
                value="{{ old('seo_keywords') }}"
                class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-white focus:border-amber-500 focus:outline-none"
                placeholder="Separadas por vírgula"
            >
            @error('seo_keywords')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

    </div>

</div>

<!-- Actions -->
<div class="flex justify-end gap-4">

    <a
        href="{{ route('admin.products.index') }}"
        class="rounded-xl border border-zinc-700 px-5 py-3 text-sm text-zinc-300 hover:border-zinc-500"
    >
        Cancelar
    </a>

    <button
        type="submit"
        class="rounded-xl bg-amber-500 px-5 py-3 text-sm font-semibold text-black hover:bg-amber-400"
    >
        Criar Produto
    </button>

</div>

</form>

@endsection
