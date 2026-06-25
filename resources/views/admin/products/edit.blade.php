@extends('admin.layouts.app')

@section('title', 'Editar Produto')
@section('heading', 'Editar Produto')
@section('subheading', 'Atualize as informações do produto')

@section('content')

<form
    method="POST"
    action="{{ route('admin.products.update', $product) }}"
    enctype="multipart/form-data"
    class="space-y-6"
>

@csrf
@method('PUT')

<!-- Basic Information -->
<div class="rounded-2xl border p-6"
     style="border-color: var(--color-border-primary); background-color: var(--color-bg-secondary);">

    <h3 class="text-lg font-semibold mb-6" style="color: var(--color-text-primary);">Informações Básicas</h3>

    <div class="grid gap-6 md:grid-cols-2">

        <div>
            <label class="mb-2 block text-sm" style="color: var(--color-text-secondary);">Nome do Produto *</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                class="w-full rounded-xl border px-4 py-3 focus:outline-none focus:ring-2 transition"
                style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); color: var(--color-text-primary);"
                onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
                onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';">
        </div>

        <div>
            <label class="mb-2 block text-sm" style="color: var(--color-text-secondary);">Slug</label>
            <input type="text" name="slug" value="{{ old('slug', $product->slug) }}" placeholder="Deixe em branco para gerar automaticamente"
                class="w-full rounded-xl border px-4 py-3 focus:outline-none focus:ring-2 transition"
                style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); color: var(--color-text-primary);"
                onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
                onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';">
        </div>

        <div>
            <label class="mb-2 block text-sm" style="color: var(--color-text-secondary);">Categoria *</label>
            <select name="category_id" required
                class="w-full rounded-xl border px-4 py-3 focus:outline-none focus:ring-2 transition"
                style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); color: var(--color-text-primary);"
                onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
                onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';">
                <option value="">Selecione uma categoria</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="mb-2 block text-sm" style="color: var(--color-text-secondary);">Preço (R$) *</label>
            <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price) }}" required
                class="w-full rounded-xl border px-4 py-3 focus:outline-none focus:ring-2 transition"
                style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); color: var(--color-text-primary);"
                onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
                onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';">
        </div>

        <div class="md:col-span-2">
            <label class="mb-2 block text-sm" style="color: var(--color-text-secondary);">Descrição Curta</label>
            <textarea name="short_description" rows="3" placeholder="Breve descrição para listagens"
                class="w-full rounded-xl border px-4 py-3 focus:outline-none focus:ring-2 transition"
                style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); color: var(--color-text-primary);"
                onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
                onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';">{{ old('short_description', $product->short_description) }}</textarea>
        </div>

        <div class="md:col-span-2">
            <label class="mb-2 block text-sm" style="color: var(--color-text-secondary);">Descrição Completa</label>
            <textarea name="description" rows="6" placeholder="Descrição detalhada do produto"
                class="w-full rounded-xl border px-4 py-3 focus:outline-none focus:ring-2 transition"
                style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); color: var(--color-text-primary);"
                onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
                onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';">{{ old('description', $product->description) }}</textarea>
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
            <input type="text" name="material" value="{{ old('material', $product->material) }}" placeholder="Ex: MDF, Acrílico"
                class="w-full rounded-xl border px-4 py-3 focus:outline-none focus:ring-2 transition"
                style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); color: var(--color-text-primary);"
                onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
                onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';">
        </div>

        <div>
            <label class="mb-2 block text-sm" style="color: var(--color-text-secondary);">Altura (cm)</label>
            <input type="number" step="0.1" min="0" name="height" value="{{ old('height', $product->height) }}"
                class="w-full rounded-xl border px-4 py-3 focus:outline-none focus:ring-2 transition"
                style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); color: var(--color-text-primary);"
                onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
                onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';">
        </div>

        <div>
            <label class="mb-2 block text-sm" style="color: var(--color-text-secondary);">Largura (cm)</label>
            <input type="number" step="0.1" min="0" name="width" value="{{ old('width', $product->width) }}"
                class="w-full rounded-xl border px-4 py-3 focus:outline-none focus:ring-2 transition"
                style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); color: var(--color-text-primary);"
                onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
                onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';">
        </div>

        <div>
            <label class="mb-2 block text-sm" style="color: var(--color-text-secondary);">Espessura (cm)</label>
            <input type="number" step="0.1" min="0" name="thickness" value="{{ old('thickness', $product->thickness) }}"
                class="w-full rounded-xl border px-4 py-3 focus:outline-none focus:ring-2 transition"
                style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); color: var(--color-text-primary);"
                onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
                onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';">
        </div>

        <div>
            <label class="mb-2 block text-sm" style="color: var(--color-text-secondary);">Dias de Produção</label>
            <input type="number" min="1" name="production_days" value="{{ old('production_days', $product->production_days) }}" placeholder="Ex: 7"
                class="w-full rounded-xl border px-4 py-3 focus:outline-none focus:ring-2 transition"
                style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); color: var(--color-text-primary);"
                onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
                onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';">
        </div>

    </div>

</div>

<!-- Status and Flags -->
<div class="rounded-2xl border p-6"
     style="border-color: var(--color-border-primary); background-color: var(--color-bg-secondary);">

    <h3 class="text-lg font-semibold mb-6" style="color: var(--color-text-primary);">Status e Destaques</h3>

    <div class="flex flex-wrap gap-6">

        <label class="flex items-center gap-3 cursor-pointer">
            <input type="checkbox" name="active" value="1" {{ old('active', $product->active) ? 'checked' : '' }}
                class="w-5 h-5 rounded" style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); accent-color: var(--color-accent-primary);">
            <span class="text-sm" style="color: var(--color-text-secondary);">Produto Ativo</span>
        </label>

        <label class="flex items-center gap-3 cursor-pointer">
            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}
                class="w-5 h-5 rounded" style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); accent-color: var(--color-accent-primary);">
            <span class="text-sm" style="color: var(--color-text-secondary);">Produto em Destaque</span>
        </label>

        <label class="flex items-center gap-3 cursor-pointer">
            <input type="checkbox" name="is_best_seller" value="1" {{ old('is_best_seller', $product->is_best_seller) ? 'checked' : '' }}
                class="w-5 h-5 rounded" style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); accent-color: var(--color-accent-primary);">
            <span class="text-sm" style="color: var(--color-text-secondary);">Mais Vendido</span>
        </label>

    </div>

</div>

<!-- Images -->
<div class="rounded-2xl border p-6"
     style="border-color: var(--color-border-primary); background-color: var(--color-bg-secondary);">

    <h3 class="text-lg font-semibold mb-6" style="color: var(--color-text-primary);">Imagens</h3>

    <!-- Existing Images -->
    @if($product->images->count() > 0)
        <div class="mb-6">
            <label class="mb-3 block text-sm" style="color: var(--color-text-secondary);">Imagens Atuais</label>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($product->images as $index => $image)
                    <div class="relative group image-card rounded-xl" 
                        style="{{ $image->is_primary ? 'border: 2px solid var(--color-accent-primary); outline: 2px solid var(--color-accent-primary); outline-offset: 2px;' : '' }}" 
                        data-image-id="{{ $image->id }}">
                        <img
                            src="{{ $image->image_url }}"
                            alt="{{ $image->alt_text }}"
                            class="w-full h-32 object-cover rounded-xl border"
                            style="border-color: var(--color-border-secondary);">
                        <span class="absolute top-2 left-2 text-xs px-2 py-1 rounded-full font-semibold" 
                            style="background-color: var(--color-bg-secondary); color: var(--color-text-primary); opacity: 0.9;">
                            Foto {{ $index + 1 }}
                        </span>
                        @if($image->is_primary)
                            <span class="absolute top-2 right-2 text-xs px-2 py-1 rounded-full font-semibold text-white"
                                style="background-color: var(--color-accent-primary);">
                                Principal
                            </span>
                        @endif
                        <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition rounded-xl flex items-center justify-center gap-2"
                            style="background-color: rgba(0, 0, 0, 0.7);">
                            @if(!$image->is_primary)
                                <button type="button" onclick="setPrimaryImage({{ $image->id }})"
                                    class="px-3 py-2 text-xs rounded-lg font-semibold transition text-white"
                                    style="background-color: var(--color-accent-primary);"
                                    onmouseover="this.style.backgroundColor = 'var(--color-accent-light)';"
                                    onmouseout="this.style.backgroundColor = 'var(--color-accent-primary)';">
                                    Principal
                                </button>
                            @endif
                            <button type="button" onclick="deleteImage({{ $image->id }})"
                                class="px-3 py-2 text-xs rounded-lg font-semibold transition text-white"
                                style="background-color: var(--color-error-bg);"
                                onmouseover="this.style.backgroundColor = 'var(--color-error-bg-hover)';"
                                onmouseout="this.style.backgroundColor = 'var(--color-error-bg)';">
                                Excluir
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Upload New Images -->
    <div>
        <label class="mb-3 block text-sm" style="color: var(--color-text-secondary);">Adicionar Novas Imagens</label>
        <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/jpg,image/webp"
            class="w-full rounded-xl border px-4 py-3 text-white focus:outline-none focus:ring-2 transition"
            style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); color: var(--color-text-primary);"
            onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
            onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';">
        <p class="mt-2 text-xs" style="color: var(--color-text-quaternary);">Formatos aceitos: JPEG, PNG, JPG, WEBP (máx. 5MB por imagem)</p>
    </div>

</div>

<!-- SEO -->
<div class="rounded-2xl border p-6"
     style="border-color: var(--color-border-primary); background-color: var(--color-bg-secondary);">

    <h3 class="text-lg font-semibold mb-6" style="color: var(--color-text-primary);">SEO</h3>

    <div class="grid gap-6 md:grid-cols-1">

        <div>
            <label class="mb-2 block text-sm" style="color: var(--color-text-secondary);">Título SEO</label>
            <input type="text" name="seo_title" value="{{ old('seo_title', $product->seo_title) }}" placeholder="Título para mecanismos de busca"
                class="w-full rounded-xl border px-4 py-3 focus:outline-none focus:ring-2 transition"
                style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); color: var(--color-text-primary);"
                onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
                onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';">
        </div>

        <div>
            <label class="mb-2 block text-sm" style="color: var(--color-text-secondary);">Descrição SEO</label>
            <textarea name="seo_description" rows="3" placeholder="Descrição para mecanismos de busca"
                class="w-full rounded-xl border px-4 py-3 focus:outline-none focus:ring-2 transition"
                style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); color: var(--color-text-primary);"
                onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
                onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';">{{ old('seo_description', $product->seo_description) }}</textarea>
        </div>

        <div>
            <label class="mb-2 block text-sm" style="color: var(--color-text-secondary);">Palavras-chave SEO</label>
            <input type="text" name="seo_keywords" value="{{ old('seo_keywords', $product->seo_keywords) }}" placeholder="Separadas por vírgula"
                class="w-full rounded-xl border px-4 py-3 focus:outline-none focus:ring-2 transition"
                style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); color: var(--color-text-primary);"
                onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
                onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';">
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
        class="rounded-xl px-5 py-3 text-sm font-semibold text-white transition"
        style="background-color: var(--color-accent-primary);"
        onmouseover="this.style.backgroundColor = 'var(--color-accent-light)';"
        onmouseout="this.style.backgroundColor = 'var(--color-accent-primary)';">
        Salvar Alterações
    </button>

</div>

</form>

<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
const setPrimaryImageUrl = @json(route('admin.products.images.set-primary', [$product, '__IMAGE__']));
const deleteImageUrl = @json(route('admin.products.images.delete', [$product, '__IMAGE__']));

async function setPrimaryImage(imageId) {
    if (!confirm('Definir esta imagem como principal?')) return;

    try {
        const response = await fetch(setPrimaryImageUrl.replace('__IMAGE__', imageId), {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
        });

        const data = await response.json().catch(() => ({}));

        if (response.ok) {
            location.reload();
            return;
        }

        alert(data.error || 'Erro ao definir imagem principal.');
    } catch (error) {
        alert('Erro ao definir imagem principal.');
    }
}

async function deleteImage(imageId) {
    if (!confirm('Tem certeza que deseja excluir esta imagem?')) return;

    try {
        const response = await fetch(deleteImageUrl.replace('__IMAGE__', imageId), {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
        });

        const data = await response.json().catch(() => ({}));

        if (response.ok) {
            location.reload();
            return;
        }

        alert(data.error || 'Erro ao excluir imagem.');
    } catch (error) {
        alert('Erro ao excluir imagem.');
    }
}
</script>

@endsection
