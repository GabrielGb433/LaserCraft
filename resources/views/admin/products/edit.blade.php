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
                value="{{ old('name', $product->name) }}"
                class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-white focus:border-amber-500 focus:outline-none"
                required
            >
        </div>

        <div>
            <label class="mb-2 block text-sm text-zinc-300">
                Slug
            </label>
            <input
                type="text"
                name="slug"
                value="{{ old('slug', $product->slug) }}"
                class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-white focus:border-amber-500 focus:outline-none"
                placeholder="Deixe em branco para gerar automaticamente"
            >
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
                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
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
                value="{{ old('price', $product->price) }}"
                class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-white focus:border-amber-500 focus:outline-none"
                required
            >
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
            >{{ old('short_description', $product->short_description) }}</textarea>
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
            >{{ old('description', $product->description) }}</textarea>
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
                value="{{ old('material', $product->material) }}"
                class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-white focus:border-amber-500 focus:outline-none"
                placeholder="Ex: MDF, Acrílico"
            >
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
                value="{{ old('height', $product->height) }}"
                class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-white focus:border-amber-500 focus:outline-none"
            >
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
                value="{{ old('width', $product->width) }}"
                class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-white focus:border-amber-500 focus:outline-none"
            >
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
                value="{{ old('thickness', $product->thickness) }}"
                class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-white focus:border-amber-500 focus:outline-none"
            >
        </div>

        <div>
            <label class="mb-2 block text-sm text-zinc-300">
                Dias de Produção
            </label>
            <input
                type="number"
                min="1"
                name="production_days"
                value="{{ old('production_days', $product->production_days) }}"
                class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-white focus:border-amber-500 focus:outline-none"
                placeholder="Ex: 7"
            >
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
                {{ old('active', $product->active) ? 'checked' : '' }}
                class="w-5 h-5 rounded border-zinc-700 bg-zinc-950 text-amber-500 focus:ring-amber-500"
            >
            <span class="text-sm text-zinc-300">Produto Ativo</span>
        </label>

        <label class="flex items-center gap-3 cursor-pointer">
            <input
                type="checkbox"
                name="is_featured"
                value="1"
                {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}
                class="w-5 h-5 rounded border-zinc-700 bg-zinc-950 text-amber-500 focus:ring-amber-500"
            >
            <span class="text-sm text-zinc-300">Produto em Destaque</span>
        </label>

        <label class="flex items-center gap-3 cursor-pointer">
            <input
                type="checkbox"
                name="is_best_seller"
                value="1"
                {{ old('is_best_seller', $product->is_best_seller) ? 'checked' : '' }}
                class="w-5 h-5 rounded border-zinc-700 bg-zinc-950 text-amber-500 focus:ring-amber-500"
            >
            <span class="text-sm text-zinc-300">Mais Vendido</span>
        </label>

    </div>

</div>

<!-- Images -->
<div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-6">

    <h3 class="text-lg font-semibold text-white mb-6">Imagens</h3>

    <!-- Existing Images -->
    @if($product->images->count() > 0)
        <div class="mb-6">
            <label class="mb-3 block text-sm text-zinc-300">Imagens Atuais</label>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($product->images as $index => $image)
                    <div class="relative group image-card {{ $image->is_primary ? 'ring-2 ring-amber-500 ring-offset-2 ring-offset-zinc-900' : '' }}" data-image-id="{{ $image->id }}">
                        <img
                            src="{{ $image->image_url }}"
                            alt="{{ $image->alt_text }}"
                            class="w-full h-32 object-cover rounded-xl border border-zinc-700"
                        >
                        <span class="absolute top-2 left-2 bg-zinc-800/90 text-white text-xs px-2 py-1 rounded-full font-semibold">
                            Foto {{ $index + 1 }}
                        </span>
                        @if($image->is_primary)
                            <span class="absolute top-2 right-2 bg-amber-500 text-black text-xs px-2 py-1 rounded-full font-semibold">
                                Principal
                            </span>
                        @endif
                        <div class="absolute inset-0 bg-black/70 opacity-0 group-hover:opacity-100 transition rounded-xl flex items-center justify-center gap-2">
                            @if(!$image->is_primary)
                                <button
                                    type="button"
                                    onclick="setPrimaryImage({{ $image->id }})"
                                    class="px-3 py-2 bg-amber-500 text-black text-xs rounded-lg font-semibold hover:bg-amber-400 transition"
                                >
                                    Principal
                                </button>
                            @endif
                            <button
                                type="button"
                                onclick="deleteImage({{ $image->id }})"
                                class="px-3 py-2 bg-red-500 text-white text-xs rounded-lg font-semibold hover:bg-red-400 transition"
                            >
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
        <label class="mb-3 block text-sm text-zinc-300">Adicionar Novas Imagens</label>
        <input
            type="file"
            name="images[]"
            multiple
            accept="image/jpeg,image/png,image/jpg,image/webp"
            class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-white focus:border-amber-500 focus:outline-none"
        >
        <p class="mt-2 text-xs text-zinc-500">Formatos aceitos: JPEG, PNG, JPG, WEBP (máx. 5MB por imagem)</p>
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
                value="{{ old('seo_title', $product->seo_title) }}"
                class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-white focus:border-amber-500 focus:outline-none"
                placeholder="Título para mecanismos de busca"
            >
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
            >{{ old('seo_description', $product->seo_description) }}</textarea>
        </div>

        <div>
            <label class="mb-2 block text-sm text-zinc-300">
                Palavras-chave SEO
            </label>
            <input
                type="text"
                name="seo_keywords"
                value="{{ old('seo_keywords', $product->seo_keywords) }}"
                class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-3 text-white focus:border-amber-500 focus:outline-none"
                placeholder="Separadas por vírgula"
            >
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
        Salvar Alterações
    </button>

</div>

</form>

<script>
async function setPrimaryImage(imageId) {
    if (!confirm('Definir esta imagem como principal?')) return;
    
    try {
        const response = await fetch(`{{ route('admin.products.images.set-primary', [$product, ':image']) }}`.replace(':image', imageId), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        if (response.ok) {
            location.reload();
        }
    } catch (error) {
        alert('Erro ao definir imagem principal');
    }
}

async function deleteImage(imageId) {
    if (!confirm('Tem certeza que deseja excluir esta imagem?')) return;
    
    try {
        const response = await fetch(`{{ route('admin.products.images.delete', [$product, ':image']) }}`.replace(':image', imageId), {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        if (response.ok) {
            location.reload();
        }
    } catch (error) {
        alert('Erro ao excluir imagem');
    }
}
</script>

@endsection
