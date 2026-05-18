@extends('admin.layouts.app')

@section('title', 'Categorias')
@section('heading', 'Categorias')
@section('subheading', 'Gerencie as categorias do catálogo')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <form action="{{ route('admin.categories.index') }}" method="GET" class="flex flex-1 flex-wrap gap-2 sm:max-w-lg">
            <input type="search" name="search" value="{{ $search }}"
                placeholder="Buscar por nome..."
                class="min-w-0 flex-1 rounded-xl border border-zinc-700 bg-zinc-900/80 px-4 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-amber-500/50 focus:outline-none focus:ring-2 focus:ring-amber-500/20">
            <button type="submit"
                class="shrink-0 rounded-xl border border-zinc-700 bg-zinc-900/80 px-4 py-2.5 text-sm font-medium text-zinc-300 transition hover:border-amber-500/40 hover:text-amber-400">
                Buscar
            </button>
            @if ($search !== '')
                <a href="{{ route('admin.categories.index') }}"
                   class="shrink-0 rounded-xl border border-zinc-700 px-4 py-2.5 text-sm text-zinc-400 transition hover:text-white">
                    Limpar
                </a>
            @endif
        </form>

        <a href="{{ route('admin.categories.create') }}"
           class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-amber-500 px-5 py-2.5 text-sm font-semibold text-zinc-950 transition hover:bg-amber-400">
            + Nova categoria
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-zinc-800/80 bg-zinc-900/40 shadow-xl shadow-black/30">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-800">
                <thead class="bg-zinc-900/80">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400">Ordem</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400">Nome</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400">Slug</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400">Produtos</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400">Status</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-zinc-400">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800/80">
                    @forelse ($categories as $category)
                        <tr class="transition hover:bg-zinc-800/30">
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-zinc-300">{{ $category->order }}</td>
                            <td class="px-6 py-4">
                                <p class="font-medium text-white">{{ $category->name }}</p>
                                @if ($category->description)
                                    <p class="mt-0.5 max-w-xs truncate text-xs text-zinc-500">{{ $category->description }}</p>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-zinc-400">{{ $category->slug }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-zinc-300">{{ $category->products_count }}</td>
                            <td class="whitespace-nowrap px-6 py-4">
                                @if ($category->active)
                                    <span class="inline-flex rounded-full bg-emerald-500/10 px-2.5 py-1 text-xs font-medium text-emerald-400">Ativa</span>
                                @else
                                    <span class="inline-flex rounded-full bg-zinc-700/50 px-2.5 py-1 text-xs font-medium text-zinc-400">Inativa</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right text-sm">
                                <a href="{{ route('admin.categories.edit', $category) }}"
                                   class="mr-3 text-amber-400 transition hover:text-amber-300">Editar</a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Excluir a categoria «{{ addslashes($category->name) }}»? Todos os produtos vinculados também serão removidos.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 transition hover:text-red-300">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-zinc-500">
                                @if ($search !== '')
                                    Nenhuma categoria encontrada para «{{ $search }}».
                                @else
                                    Nenhuma categoria cadastrada.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($categories->hasPages())
        <div class="mt-6 [&_a]:text-zinc-400 [&_a:hover]:text-amber-400 [&_span]:text-zinc-500 [&_.bg-white]:!bg-zinc-900 [&_.border-gray-300]:!border-zinc-700 [&_.text-gray-700]:!text-zinc-300 [&_.text-gray-500]:!text-zinc-500">
            {{ $categories->links() }}
        </div>
    @endif
@endsection
