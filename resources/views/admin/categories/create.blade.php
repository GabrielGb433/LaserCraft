@extends('admin.layouts.app')

@section('title', 'Nova categoria')
@section('heading', 'Nova categoria')
@section('subheading', 'Preencha os dados da categoria')

@section('content')
    <form action="{{ route('admin.categories.store') }}" method="POST"
          class="max-w-2xl rounded-2xl border border-zinc-800/80 bg-zinc-900/40 p-6 shadow-xl shadow-black/30">
        @csrf
        @include('admin.categories._form')
        <div class="mt-8 flex gap-3">
            <button type="submit"
                class="rounded-xl bg-amber-500 px-6 py-2.5 text-sm font-semibold text-zinc-950 transition hover:bg-amber-400">
                Salvar
            </button>
            <a href="{{ route('admin.categories.index') }}"
               class="rounded-xl border border-zinc-700 px-6 py-2.5 text-sm text-zinc-300 transition hover:border-zinc-600 hover:text-white">
                Cancelar
            </a>
        </div>
    </form>
@endsection
