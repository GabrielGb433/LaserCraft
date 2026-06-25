@extends('admin.layouts.app')

@section('title', 'Produtos')
@section('heading', 'Produtos')
@section('subheading', 'Gerencie os produtos do catálogo')

@section('content')

<div class="space-y-6">

<!-- Filters and Search -->
<div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4">

    <form method="GET" class="flex flex-wrap items-center gap-3">
        <input
            type="text"
            name="search"
            placeholder="Buscar produto..."
            value="{{ request('search') }}"
            class="w-64 rounded-xl border px-4 py-3 focus:outline-none transition"
            style="
              border-color: var(--color-border-primary);
              background-color: var(--color-bg-secondary);
              color: var(--color-text-primary);
            "
            onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
            onblur="this.style.borderColor = 'var(--color-border-primary)'; this.style.boxShadow = '';">

        <select
            name="category"
            class="rounded-xl border px-4 py-3 focus:outline-none transition"
            style="
              border-color: var(--color-border-primary);
              background-color: var(--color-bg-secondary);
              color: var(--color-text-primary);
            "
            onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
            onblur="this.style.borderColor = 'var(--color-border-primary)'; this.style.boxShadow = '';">
            <option value="">Todas categorias</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <select
            name="status"
            class="rounded-xl border px-4 py-3 focus:outline-none transition"
            style="
              border-color: var(--color-border-primary);
              background-color: var(--color-bg-secondary);
              color: var(--color-text-primary);
            "
            onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
            onblur="this.style.borderColor = 'var(--color-border-primary)'; this.style.boxShadow = '';">
            <option value="">Todos status</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Ativo</option>
            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inativo</option>
        </select>

        <label class="flex items-center gap-2 text-sm transition" style="color: var(--color-text-secondary);">
            <input
                type="checkbox"
                name="featured"
                value="1"
                {{ request('featured') === '1' ? 'checked' : '' }}
                class="rounded"
                style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); accent-color: var(--color-accent-primary);">
            Destaque
        </label>

        <label class="flex items-center gap-2 text-sm transition" style="color: var(--color-text-secondary);">
            <input
                type="checkbox"
                name="best_seller"
                value="1"
                {{ request('best_seller') === '1' ? 'checked' : '' }}
                class="rounded"
                style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); accent-color: var(--color-accent-primary);">
            Mais vendidos
        </label>

        <button
            type="submit"
            class="rounded-xl border px-5 py-3 text-sm font-medium transition"
            style="
              border-color: var(--color-border-secondary);
              color: var(--color-text-secondary);
            "
            onmouseover="this.style.borderColor = 'var(--color-accent-light)'; this.style.color = 'var(--color-accent-light)';"
            onmouseout="this.style.borderColor = 'var(--color-border-secondary)'; this.style.color = 'var(--color-text-secondary)';">
            Filtrar
        </button>

        @if(request()->hasAny(['search', 'category', 'status', 'featured', 'best_seller']))
            <a
                href="{{ route('admin.products.index') }}"
                class="text-sm transition"
                style="color: var(--color-text-tertiary);"
                onmouseover="this.style.color = 'var(--color-accent-light)';"
                onmouseout="this.style.color = 'var(--color-text-tertiary)';">
                Limpar filtros
            </a>
        @endif
    </form>

    <a
        href="{{ route('admin.products.create') }}"
        class="rounded-xl px-5 py-3 text-sm font-semibold text-zinc-950 transition"
        style="background-color: var(--color-accent-primary);"
        onmouseover="this.style.backgroundColor = 'var(--color-accent-light)';"
        onmouseout="this.style.backgroundColor = 'var(--color-accent-primary)';">
        + Novo Produto
    </a>

</div>

<!-- Products Table -->
<div class="overflow-hidden rounded-2xl border"
     style="
       border-color: var(--color-border-primary);
       background-color: var(--color-bg-secondary);
     ">

    <table class="min-w-full divide-y" style="border-color: var(--color-border-primary);">

        <thead style="background-color: var(--color-bg-secondary);">
            <tr>

                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider" style="color: var(--color-text-tertiary);">
                    Produto
                </th>

                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider" style="color: var(--color-text-tertiary);">
                    Categoria
                </th>

                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider" style="color: var(--color-text-tertiary);">
                    Preço
                </th>

                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider" style="color: var(--color-text-tertiary);">
                    Status
                </th>

                <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider" style="color: var(--color-text-tertiary);">
                    Ações
                </th>

            </tr>
        </thead>

        <tbody class="divide-y" style="border-color: var(--color-border-primary);">

            @forelse($products as $product)

                <tr class="transition" style="background-color: transparent;"
                    onmouseover="this.style.backgroundColor = 'var(--color-bg-hover)';"
                    onmouseout="this.style.backgroundColor = 'transparent';">

                    <td class="px-6 py-4">

                        <div class="flex items-center gap-4">

                            @if($product->primaryImage)
                                <img
                                    src="{{ $product->primaryImage->image_url }}"
                                    alt="{{ $product->name }}"
                                    class="h-14 w-14 rounded-xl object-cover border"
                                    style="border-color: var(--color-border-secondary);">
                            @else
                                <div class="h-14 w-14 rounded-xl border flex items-center justify-center" style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary);">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: var(--color-text-quaternary);">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            @endif

                            <div>
                                <div class="flex items-center gap-2">
                                    <p class="font-semibold" style="color: var(--color-text-primary);">
                                        {{ $product->name }}
                                    </p>
                                    @if($product->is_featured)
                                        <span class="rounded-full px-2 py-0.5 text-xs font-semibold" 
                              style="background-color: var(--color-accent-bg-light); color: var(--color-accent-light);">
                                            Destaque
                                        </span>
                                    @endif
                                    @if($product->is_best_seller)
                                        <span class="rounded-full px-2 py-0.5 text-xs font-semibold" 
                              style="background-color: var(--color-accent-bg); color: var(--color-accent-primary);">
                                            Mais vendido
                                        </span>
                                    @endif
                                </div>

                                <p class="text-sm" style="color: var(--color-text-tertiary);">
                                    {{ $product->short_description ?? '-' }}
                                </p>
                            </div>

                        </div>

                    </td>

                    <td class="px-6 py-4" style="color: var(--color-text-secondary);">
                        {{ $product->category->name ?? '-' }}
                    </td>

                    <td class="px-6 py-4" style="color: var(--color-text-secondary);">
                        {{ $product->formatted_price }}
                    </td>

                    <td class="px-6 py-4">

                        @if($product->active)
                            <span class="rounded-full px-3 py-1 text-xs font-semibold" 
                  style="background-color: var(--color-success-bg); color: var(--color-success-text);">
                                Ativo
                            </span>
                        @else
                            <span class="rounded-full px-3 py-1 text-xs font-semibold" 
                  style="background-color: var(--color-error-bg); color: var(--color-error-text);">
                                Inativo
                            </span>
                        @endif

                    </td>

                    <td class="px-6 py-4">

                        <div class="flex justify-end gap-4">

                            <a
                                href="{{ route('admin.products.edit', $product) }}"
                                class="transition"
                                style="color: var(--color-accent-light);"
                                onmouseover="this.style.opacity = '0.8';"
                                onmouseout="this.style.opacity = '1';">
                                Editar
                            </a>

                            <form
                                method="POST"
                                action="{{ route('admin.products.destroy', $product) }}"
                                onsubmit="return confirm('Deseja excluir este produto?');"
                                class="inline">
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="transition"
                                    style="color: var(--color-error-text);"
                                    onmouseover="this.style.opacity = '0.8';"
                                    onmouseout="this.style.opacity = '1';">
                                    Excluir
                                </button>
                            </form>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="5" class="px-6 py-12 text-center" style="color: var(--color-text-quaternary);">
                        Nenhum produto encontrado.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

<!-- Pagination -->
<div>
    {{ $products->links() }}
</div>

</div>

@endsection
