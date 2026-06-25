@extends('admin.layouts.app')

@section('title', 'Editar categoria')
@section('heading', 'Editar categoria')
@section('subheading', $category->name)

@section('content')
    <form action="{{ route('admin.categories.update', $category) }}" method="POST"
          class="max-w-2xl rounded-2xl border p-6 shadow-xl"
          style="
            border-color: var(--color-border-primary);
            background-color: var(--color-bg-secondary);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
          ">
        @csrf
        @method('PUT')
        @include('admin.categories._form', ['category' => $category])
        <div class="mt-8 flex flex-wrap gap-3">
            <button type="submit"
                class="rounded-xl px-6 py-2.5 text-sm font-semibold text-zinc-950 transition"
                style="background-color: var(--color-accent-primary);"
                onmouseover="this.style.backgroundColor = 'var(--color-accent-light)';"
                onmouseout="this.style.backgroundColor = 'var(--color-accent-primary)';">
                Atualizar
            </button>
            <a href="{{ route('admin.categories.index') }}"
               class="rounded-xl border px-6 py-2.5 text-sm transition"
               style="
                 border-color: var(--color-border-secondary);
                 color: var(--color-text-secondary);
               "
               onmouseover="this.style.borderColor = 'var(--color-border-primary)'; this.style.color = 'var(--color-text-primary)';"
               onmouseout="this.style.borderColor = 'var(--color-border-secondary)'; this.style.color = 'var(--color-text-secondary)';">
                Cancelar
            </a>
        </div>
    </form>

    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="mt-8 max-w-2xl"
          onsubmit="return confirm('Excluir «{{ addslashes($category->name) }}»? {{ $category->products_count }} produto(s) vinculado(s) também serão removidos.');">
        @csrf
        @method('DELETE')
        <button type="submit"
            class="rounded-xl border px-6 py-2.5 text-sm font-medium transition"
            style="
              border-color: var(--color-error);
              background-color: var(--color-error-bg);
              color: var(--color-error-text);
            "
            onmouseover="this.style.backgroundColor = 'var(--color-error-bg)';"
            onmouseout="this.style.backgroundColor = 'var(--color-error-bg)';">
            Excluir categoria
        </button>
    </form>
@endsection
