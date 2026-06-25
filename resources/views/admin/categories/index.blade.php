@extends('admin.layouts.app')

@section('title', 'Categorias')
@section('heading', 'Categorias')
@section('subheading', 'Gerencie as categorias do catálogo')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <form action="{{ route('admin.categories.index') }}" method="GET" class="flex flex-1 flex-wrap gap-2 sm:max-w-lg">
            <input type="search" name="search" value="{{ $search }}"
                placeholder="Buscar por nome..."
                class="min-w-0 flex-1 rounded-xl border px-4 py-2.5 text-sm placeholder-opacity-60 focus:outline-none focus:ring-2 transition"
                style="
                  border-color: var(--color-border-secondary);
                  background-color: var(--color-bg-secondary);
                  color: var(--color-text-primary);
                  focus-ring-color: var(--color-accent-primary);
                "
                onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
                onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';">
            <button type="submit"
                class="shrink-0 rounded-xl border px-4 py-2.5 text-sm font-medium transition"
                style="
                  border-color: var(--color-border-secondary);
                  background-color: var(--color-bg-secondary);
                  color: var(--color-text-secondary);
                "
                onmouseover="this.style.borderColor = 'var(--color-accent-light)'; this.style.color = 'var(--color-accent-light)';"
                onmouseout="this.style.borderColor = 'var(--color-border-secondary)'; this.style.color = 'var(--color-text-secondary)';">
                Buscar
            </button>
            @if ($search !== '')
                <a href="{{ route('admin.categories.index') }}"
                   class="shrink-0 rounded-xl border px-4 py-2.5 text-sm transition"
                   style="
                     border-color: var(--color-border-secondary);
                     color: var(--color-text-tertiary);
                   "
                   onmouseover="this.style.color = 'var(--color-text-primary)';"
                   onmouseout="this.style.color = 'var(--color-text-tertiary)';">
                    Limpar
                </a>
            @endif
        </form>

        <a href="{{ route('admin.categories.create') }}"
           class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold transition"
           style="
             background-color: var(--color-accent-primary);
             color: #09090b;
           "
           onmouseover="this.style.backgroundColor = 'var(--color-accent-light)';"
           onmouseout="this.style.backgroundColor = 'var(--color-accent-primary)';">
            + Nova categoria
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border shadow-xl"
         style="border-color: var(--color-border-primary); background-color: var(--color-bg-secondary); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y" style="border-color: var(--color-border-primary);">
                <thead style="background-color: var(--color-bg-secondary);">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider" style="color: var(--color-text-tertiary);">Ordem</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider" style="color: var(--color-text-tertiary);">Nome</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider" style="color: var(--color-text-tertiary);">Slug</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider" style="color: var(--color-text-tertiary);">Produtos</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider" style="color: var(--color-text-tertiary);">Status</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider" style="color: var(--color-text-tertiary);">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y" style="border-color: var(--color-border-primary);">
                    @forelse ($categories as $category)
                        <tr class="transition" style="background-color: transparent;"
                            onmouseover="this.style.backgroundColor = 'var(--color-bg-hover)';"
                            onmouseout="this.style.backgroundColor = 'transparent';">
                            <td class="whitespace-nowrap px-6 py-4 text-sm" style="color: var(--color-text-secondary);">{{ $category->order }}</td>
                            <td class="px-6 py-4">
                                <p class="font-medium" style="color: var(--color-text-primary);">{{ $category->name }}</p>
                                @if ($category->description)
                                    <p class="mt-0.5 max-w-xs truncate text-xs" style="color: var(--color-text-quaternary);">{{ $category->description }}</p>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm" style="color: var(--color-text-tertiary);">{{ $category->slug }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm" style="color: var(--color-text-secondary);">{{ $category->products_count }}</td>
                            <td class="whitespace-nowrap px-6 py-4">
                                @if ($category->active)
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium" 
                                          style="background-color: var(--color-success-bg); color: var(--color-success-text);">Ativa</span>
                                @else
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium"
                                          style="background-color: var(--color-bg-tertiary); color: var(--color-text-tertiary);">Inativa</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right text-sm">
                                <a href="{{ route('admin.categories.edit', $category) }}"
                                   class="mr-3 transition"
                                   style="color: var(--color-accent-light);"
                                   onmouseover="this.style.opacity = '0.8';"
                                   onmouseout="this.style.opacity = '1';">Editar</a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Excluir a categoria «{{ addslashes($category->name) }}»? Todos os produtos vinculados também serão removidos.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="transition" style="color: var(--color-error-text);"
                                            onmouseover="this.style.opacity = '0.8';"
                                            onmouseout="this.style.opacity = '1';">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center" style="color: var(--color-text-quaternary);">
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
        <div class="mt-6"
             style="
               --tw-text-opacity: 1;
               [&_a]: {
                 color: var(--color-text-tertiary);
               }
             ">
            <style scoped>
                .pagination {
                  color: var(--color-text-tertiary);
                }
                .pagination a {
                  color: var(--color-text-tertiary);
                }
                .pagination a:hover {
                  color: var(--color-accent-light);
                }
                .pagination span {
                  color: var(--color-text-quaternary);
                }
                .pagination .active span {
                  background-color: var(--color-accent-primary);
                  color: #09090b;
                }
            </style>
            {{ $categories->links() }}
        </div>
    @endif
@endsection
