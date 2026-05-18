@extends('admin.layouts.app')

@section('title', 'Editar categoria')
@section('heading', 'Editar categoria')
@section('subheading', $category->name)

@section('content')
    <form action="{{ route('admin.categories.update', $category) }}" method="POST"
          class="max-w-2xl rounded-2xl border border-zinc-800/80 bg-zinc-900/40 p-6 shadow-xl shadow-black/30">
        @csrf
        @method('PUT')
        @include('admin.categories._form', ['category' => $category])
        <div class="mt-8 flex flex-wrap gap-3">
            <button type="submit"
                class="rounded-xl bg-amber-500 px-6 py-2.5 text-sm font-semibold text-zinc-950 transition hover:bg-amber-400">
                Atualizar
            </button>
            <a href="{{ route('admin.categories.index') }}"
               class="rounded-xl border border-zinc-700 px-6 py-2.5 text-sm text-zinc-300 transition hover:border-zinc-600 hover:text-white">
                Cancelar
            </a>
        </div>
    </form>

    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="mt-8 max-w-2xl"
          onsubmit="return confirm('Excluir «{{ addslashes($category->name) }}»? {{ $category->products_count }} produto(s) vinculado(s) também serão removidos.');">
        @csrf
        @method('DELETE')
        <button type="submit"
            class="rounded-xl border border-red-500/40 bg-red-500/10 px-6 py-2.5 text-sm font-medium text-red-400 transition hover:bg-red-500/20">
            Excluir categoria
        </button>
    </form>
@endsection
