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
            class="w-64 rounded-xl border border-zinc-800 bg-zinc-900 px-4 py-3 text-white placeholder:text-zinc-500 focus:border-amber-500 focus:outline-none"
        >

        <select
            name="category"
            class="rounded-xl border border-zinc-800 bg-zinc-900 px-4 py-3 text-white focus:border-amber-500 focus:outline-none"
        >
            <option value="">Todas categorias</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <select
            name="status"
            class="rounded-xl border border-zinc-800 bg-zinc-900 px-4 py-3 text-white focus:border-amber-500 focus:outline-none"
        >
            <option value="">Todos status</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Ativo</option>
            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inativo</option>
        </select>

        <label class="flex items-center gap-2 text-sm text-zinc-300">
            <input
                type="checkbox"
                name="featured"
                value="1"
                {{ request('featured') === '1' ? 'checked' : '' }}
                class="rounded border-zinc-700 bg-zinc-900 text-amber-500 focus:ring-amber-500"
            >
            Destaque
        </label>

        <label class="flex items-center gap-2 text-sm text-zinc-300">
            <input
                type="checkbox"
                name="best_seller"
                value="1"
                {{ request('best_seller') === '1' ? 'checked' : '' }}
                class="rounded border-zinc-700 bg-zinc-900 text-amber-500 focus:ring-amber-500"
            >
            Mais vendidos
        </label>

        <button
            type="submit"
            class="rounded-xl border border-zinc-700 px-5 py-3 text-sm font-medium text-white hover:border-amber-500 hover:text-amber-400 transition"
        >
            Filtrar
        </button>

        @if(request()->hasAny(['search', 'category', 'status', 'featured', 'best_seller']))
            <a
                href="{{ route('admin.products.index') }}"
                class="text-sm text-zinc-400 hover:text-amber-400 transition"
            >
                Limpar filtros
            </a>
        @endif
    </form>

    <a
        href="{{ route('admin.products.create') }}"
        class="rounded-xl bg-amber-500 px-5 py-3 text-sm font-semibold text-black hover:bg-amber-400 transition"
    >
        + Novo Produto
    </a>

</div>

<!-- Products Table -->
<div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900">

    <table class="min-w-full divide-y divide-zinc-800">

        <thead class="bg-zinc-950">
            <tr>

                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400">
                    Produto
                </th>

                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400">
                    Categoria
                </th>

                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400">
                    Preço
                </th>

                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400">
                    Status
                </th>

                <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-zinc-400">
                    Ações
                </th>

            </tr>
        </thead>

        <tbody class="divide-y divide-zinc-800">

            @forelse($products as $product)

                <tr class="hover:bg-zinc-800/40 transition">

                    <td class="px-6 py-4">

                        <div class="flex items-center gap-4">

                            @if($product->primaryImage)
                                <img
                                    src="{{ $product->primaryImage->image_url }}"
                                    alt="{{ $product->name }}"
                                    class="h-14 w-14 rounded-xl object-cover border border-zinc-700"
                                >
                            @else
                                <div class="h-14 w-14 rounded-xl border border-zinc-700 bg-zinc-800 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            @endif

                            <div>
                                <div class="flex items-center gap-2">
                                    <p class="font-semibold text-white">
                                        {{ $product->name }}
                                    </p>
                                    @if($product->is_featured)
                                        <span class="rounded-full bg-amber-500/20 px-2 py-0.5 text-xs font-semibold text-amber-400">
                                            Destaque
                                        </span>
                                    @endif
                                    @if($product->is_best_seller)
                                        <span class="rounded-full bg-purple-500/20 px-2 py-0.5 text-xs font-semibold text-purple-400">
                                            Mais vendido
                                        </span>
                                    @endif
                                </div>

                                <p class="text-sm text-zinc-400">
                                    {{ $product->short_description ?? '-' }}
                                </p>
                            </div>

                        </div>

                    </td>

                    <td class="px-6 py-4 text-zinc-300">
                        {{ $product->category->name ?? '-' }}
                    </td>

                    <td class="px-6 py-4 text-zinc-300">
                        {{ $product->formatted_price }}
                    </td>

                    <td class="px-6 py-4">

                        @if($product->active)
                            <span class="rounded-full bg-green-500/20 px-3 py-1 text-xs font-semibold text-green-400">
                                Ativo
                            </span>
                        @else
                            <span class="rounded-full bg-red-500/20 px-3 py-1 text-xs font-semibold text-red-400">
                                Inativo
                            </span>
                        @endif

                    </td>

                    <td class="px-6 py-4">

                        <div class="flex justify-end gap-4">

                            <a
                                href="{{ route('admin.products.edit', $product) }}"
                                class="text-amber-400 hover:text-amber-300"
                            >
                                Editar
                            </a>

                            <form
                                method="POST"
                                action="{{ route('admin.products.destroy', $product) }}"
                                onsubmit="return confirm('Deseja excluir este produto?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="text-red-400 hover:text-red-300"
                                >
                                    Excluir
                                </button>
                            </form>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-zinc-500">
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
