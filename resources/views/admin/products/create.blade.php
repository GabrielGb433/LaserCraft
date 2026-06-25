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
<div class="rounded-2xl border p-6"
     style="
       border-color: var(--color-border-primary);
       background-color: var(--color-bg-secondary);
     ">

    <h3 class="text-lg font-semibold mb-6" style="color: var(--color-text-primary);">Informações Básicas</h3>

    <div class="grid gap-6 md:grid-cols-2">

        <div>
            <label class="mb-2 block text-sm" style="color: var(--color-text-secondary);">
                Nome do Produto *
            </label>
            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                class="w-full rounded-xl border px-4 py-3 focus:outline-none focus:ring-2 transition"
                style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); color: var(--color-text-primary);"
                onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
                onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';"
                required
            >
            @error('name')
                <p class="mt-1 text-sm" style="color: var(--color-error-text);">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm" style="color: var(--color-text-secondary);">
                Slug
            </label>
            <input
                type="text"
                name="slug"
                value="{{ old('slug') }}"
                class="w-full rounded-xl border px-4 py-3 focus:outline-none focus:ring-2 transition"
                style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); color: var(--color-text-primary);"
                onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
                onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';"
                placeholder="Deixe em branco para gerar automaticamente"
            >
            @error('slug')
                <p class="mt-1 text-sm" style="color: var(--color-error-text);">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm" style="color: var(--color-text-secondary);">
                Categoria *
            </label>
            <select
                name="category_id"
                class="w-full rounded-xl border px-4 py-3 focus:outline-none focus:ring-2 transition"
                style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); color: var(--color-text-primary);"
                onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
                onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';"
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
                <p class="mt-1 text-sm" style="color: var(--color-error-text);">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm" style="color: var(--color-text-secondary);">
                Preço (R$) *
            </label>
            <input
                type="number"
                step="0.01"
                min="0"
                name="price"
                value="{{ old('price') }}"
                class="w-full rounded-xl border px-4 py-3 focus:outline-none focus:ring-2 transition"
                style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); color: var(--color-text-primary);"
                onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
                onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';"
                required
            >
            @error('price')
                <p class="mt-1 text-sm" style="color: var(--color-error-text);">{{ $message }}</p>
            @enderror
        </div>

        <div class="md:col-span-2">
            <label class="mb-2 block text-sm" style="color: var(--color-text-secondary);">
                Descrição Curta
            </label>
            <textarea
                name="short_description"
                rows="3"
                class="w-full rounded-xl border px-4 py-3 focus:outline-none focus:ring-2 transition"
                style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); color: var(--color-text-primary);"
                onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
                onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';"
                placeholder="Breve descrição para listagens"
            >{{ old('short_description') }}</textarea>
            @error('short_description')
                <p class="mt-1 text-sm" style="color: var(--color-error-text);">{{ $message }}</p>
            @enderror
        </div>

        <div class="md:col-span-2">
            <label class="mb-2 block text-sm" style="color: var(--color-text-secondary);">
                Descrição Completa
            </label>
            <textarea
                name="description"
                rows="6"
                class="w-full rounded-xl border px-4 py-3 focus:outline-none focus:ring-2 transition"
                style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); color: var(--color-text-primary);"
                onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
                onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';"
                placeholder="Descrição detalhada do produto"
            >{{ old('description') }}</textarea>
            @error('description')
                <p class="mt-1 text-sm" style="color: var(--color-error-text);">{{ $message }}</p>
            @enderror
        </div>

    </div>

</div>

<!-- Specifications -->
<div class="rounded-2xl border p-6"
     style="border-color: var(--color-border-primary); background-color: var(--color-bg-secondary);">

    <h3 class="text-lg font-semibold mb-6" style="color: var(--color-text-primary);">Especificações</h3>

    <div class="grid gap-6 md:grid-cols-4">

        <div>
            <label class="mb-2 block text-sm" style="color: var(--color-text-secondary);">Material</label>
            <input type="text" name="material" value="{{ old('material') }}" placeholder="Ex: MDF, Acrílico"
                class="w-full rounded-xl border px-4 py-3 focus:outline-none focus:ring-2 transition"
                style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); color: var(--color-text-primary);"
                onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
                onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';">
            @error('material') <p class="mt-1 text-sm" style="color: var(--color-error-text);">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm" style="color: var(--color-text-secondary);">Altura (cm)</label>
            <input type="number" step="0.1" min="0" name="height" value="{{ old('height') }}"
                class="w-full rounded-xl border px-4 py-3 focus:outline-none focus:ring-2 transition"
                style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); color: var(--color-text-primary);"
                onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
                onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';">
            @error('height') <p class="mt-1 text-sm" style="color: var(--color-error-text);">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm" style="color: var(--color-text-secondary);">Largura (cm)</label>
            <input type="number" step="0.1" min="0" name="width" value="{{ old('width') }}"
                class="w-full rounded-xl border px-4 py-3 focus:outline-none focus:ring-2 transition"
                style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); color: var(--color-text-primary);"
                onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
                onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';">
            @error('width') <p class="mt-1 text-sm" style="color: var(--color-error-text);">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm" style="color: var(--color-text-secondary);">Espessura (cm)</label>
            <input type="number" step="0.1" min="0" name="thickness" value="{{ old('thickness') }}"
                class="w-full rounded-xl border px-4 py-3 focus:outline-none focus:ring-2 transition"
                style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); color: var(--color-text-primary);"
                onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
                onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';">
            @error('thickness') <p class="mt-1 text-sm" style="color: var(--color-error-text);">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm" style="color: var(--color-text-secondary);">Dias de Produção</label>
            <input type="number" min="1" name="production_days" value="{{ old('production_days') }}" placeholder="Ex: 7"
                class="w-full rounded-xl border px-4 py-3 focus:outline-none focus:ring-2 transition"
                style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); color: var(--color-text-primary);"
                onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
                onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';">
            @error('production_days') <p class="mt-1 text-sm" style="color: var(--color-error-text);">{{ $message }}</p> @enderror
        </div>

    </div>

</div>

<!-- Status and Flags -->
<div class="rounded-2xl border p-6"
     style="border-color: var(--color-border-primary); background-color: var(--color-bg-secondary);">

    <h3 class="text-lg font-semibold mb-6" style="color: var(--color-text-primary);">Status e Destaques</h3>

    <div class="flex flex-wrap gap-6">

        <label class="flex items-center gap-3 cursor-pointer">
            <input type="checkbox" name="active" value="1" {{ old('active') ? 'checked' : '' }}
                class="w-5 h-5 rounded" style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); accent-color: var(--color-accent-primary);">
            <span class="text-sm" style="color: var(--color-text-secondary);">Produto Ativo</span>
        </label>

        <label class="flex items-center gap-3 cursor-pointer">
            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}
                class="w-5 h-5 rounded" style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); accent-color: var(--color-accent-primary);">
            <span class="text-sm" style="color: var(--color-text-secondary);">Produto em Destaque</span>
        </label>

        <label class="flex items-center gap-3 cursor-pointer">
            <input type="checkbox" name="is_best_seller" value="1" {{ old('is_best_seller') ? 'checked' : '' }}
                class="w-5 h-5 rounded" style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); accent-color: var(--color-accent-primary);">
            <span class="text-sm" style="color: var(--color-text-secondary);">Mais Vendido</span>
        </label>

    </div>

</div>

<!-- Images -->
<div class="rounded-2xl border p-6"
     style="border-color: var(--color-border-primary); background-color: var(--color-bg-secondary);">

    <h3 class="text-lg font-semibold mb-6" style="color: var(--color-text-primary);">Imagens</h3>

    <div>
        <label class="mb-3 block text-sm" style="color: var(--color-text-secondary);">Carregar Imagens</label>
        <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/jpg,image/webp"
            class="w-full rounded-xl border px-4 py-3 focus:outline-none focus:ring-2 transition"
            style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); color: var(--color-text-primary);"
            onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
            onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';">
        <p class="mt-2 text-xs" style="color: var(--color-text-quaternary);">Formatos aceitos: JPEG, PNG, JPG, WEBP (máx. 5MB por imagem)</p>
        @error('images') <p class="mt-1 text-sm" style="color: var(--color-error-text);">{{ $message }}</p> @enderror
    </div>

    <div class="mt-4">
        <label class="mb-3 block text-sm" style="color: var(--color-text-secondary);">Imagem Principal</label>
        <select name="primary_image"
            class="w-full rounded-xl border px-4 py-3 focus:outline-none focus:ring-2 transition"
            style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); color: var(--color-text-primary);"
            onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
            onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';">
            <option value="">Primeira imagem será principal</option>
        </select>
        <p class="mt-2 text-xs" style="color: var(--color-text-quaternary);">Selecione qual imagem será a principal (após upload)</p>
    </div>

</div>

<!-- SEO -->
<div class="rounded-2xl border p-6"
     style="border-color: var(--color-border-primary); background-color: var(--color-bg-secondary);">

    <h3 class="text-lg font-semibold mb-6" style="color: var(--color-text-primary);">SEO</h3>

    <div class="grid gap-6 md:grid-cols-1">

        <div>
            <label class="mb-2 block text-sm" style="color: var(--color-text-secondary);">Título SEO</label>
            <input type="text" name="seo_title" value="{{ old('seo_title') }}" placeholder="Título para mecanismos de busca"
                class="w-full rounded-xl border px-4 py-3 focus:outline-none focus:ring-2 transition"
                style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); color: var(--color-text-primary);"
                onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
                onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';">
            @error('seo_title') <p class="mt-1 text-sm" style="color: var(--color-error-text);">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm" style="color: var(--color-text-secondary);">Descrição SEO</label>
            <textarea name="seo_description" rows="3" placeholder="Descrição para mecanismos de busca"
                class="w-full rounded-xl border px-4 py-3 focus:outline-none focus:ring-2 transition"
                style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); color: var(--color-text-primary);"
                onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
                onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';">{{ old('seo_description') }}</textarea>
            @error('seo_description') <p class="mt-1 text-sm" style="color: var(--color-error-text);">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm" style="color: var(--color-text-secondary);">Palavras-chave SEO</label>
            <input type="text" name="seo_keywords" value="{{ old('seo_keywords') }}" placeholder="Separadas por vírgula"
                class="w-full rounded-xl border px-4 py-3 focus:outline-none focus:ring-2 transition"
                style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); color: var(--color-text-primary);"
                onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
                onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';">
            @error('seo_keywords') <p class="mt-1 text-sm" style="color: var(--color-error-text);">{{ $message }}</p> @enderror
        </div>

    </div>

</div>

<!-- Actions -->
<div class="flex justify-end gap-4">

    <a href="{{ route('admin.products.index') }}"
        class="rounded-xl border px-5 py-3 text-sm transition"
        style="border-color: var(--color-border-secondary); color: var(--color-text-secondary);"
        onmouseover="this.style.borderColor = 'var(--color-border-primary)'; this.style.color = 'var(--color-text-primary)';"
        onmouseout="this.style.borderColor = 'var(--color-border-secondary)'; this.style.color = 'var(--color-text-secondary)';">
        Cancelar
    </a>

    <button type="submit"
        class="rounded-xl px-5 py-3 text-sm font-semibold text-zinc-950 transition"
        style="background-color: var(--color-accent-primary);"
        onmouseover="this.style.backgroundColor = 'var(--color-accent-light)';"
        onmouseout="this.style.backgroundColor = 'var(--color-accent-primary)';">
        Criar Produto
    </button>

</div>

</form>

@endsection
