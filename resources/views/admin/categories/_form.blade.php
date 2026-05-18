@php
    $category = $category ?? null;
@endphp

<div class="space-y-6">
    <div>
        <label for="name" class="mb-2 block text-sm font-medium text-zinc-300">Nome *</label>
        <input type="text" name="name" id="name" value="{{ old('name', $category?->name) }}" required
            class="w-full rounded-xl border border-zinc-700 bg-zinc-900/80 px-4 py-2.5 text-white placeholder-zinc-500 focus:border-amber-500/50 focus:outline-none focus:ring-2 focus:ring-amber-500/20">
        @error('name')
            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
        @enderror
    </div>

    @if ($category)
        <div>
            <label for="slug" class="mb-2 block text-sm font-medium text-zinc-300">Slug</label>
            <input type="text" name="slug" id="slug" value="{{ old('slug', $category->slug) }}"
                class="w-full rounded-xl border border-zinc-700 bg-zinc-900/80 px-4 py-2.5 text-white placeholder-zinc-500 focus:border-amber-500/50 focus:outline-none focus:ring-2 focus:ring-amber-500/20">
            <p class="mt-1 text-xs text-zinc-500">Deixe em branco para regenerar ao alterar o nome.</p>
            @error('slug')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>
    @endif

    <div>
        <label for="description" class="mb-2 block text-sm font-medium text-zinc-300">Descrição</label>
        <textarea name="description" id="description" rows="4"
            class="w-full rounded-xl border border-zinc-700 bg-zinc-900/80 px-4 py-2.5 text-white placeholder-zinc-500 focus:border-amber-500/50 focus:outline-none focus:ring-2 focus:ring-amber-500/20">{{ old('description', $category?->description) }}</textarea>
        @error('description')
            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="image" class="mb-2 block text-sm font-medium text-zinc-300">Imagem (caminho/URL)</label>
        <input type="text" name="image" id="image" value="{{ old('image', $category?->image) }}"
            placeholder="ex: categories/decoracao.jpg"
            class="w-full rounded-xl border border-zinc-700 bg-zinc-900/80 px-4 py-2.5 text-white placeholder-zinc-500 focus:border-amber-500/50 focus:outline-none focus:ring-2 focus:ring-amber-500/20">
        @error('image')
            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid gap-6 sm:grid-cols-2">
        <div>
            <label for="order" class="mb-2 block text-sm font-medium text-zinc-300">Ordem</label>
            <input type="number" name="order" id="order" min="0" value="{{ old('order', $category?->order ?? 0) }}"
                class="w-full rounded-xl border border-zinc-700 bg-zinc-900/80 px-4 py-2.5 text-white focus:border-amber-500/50 focus:outline-none focus:ring-2 focus:ring-amber-500/20">
            @error('order')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>
        <div class="flex items-end">
            <label class="flex w-full cursor-pointer items-center gap-3 rounded-xl border border-zinc-700 bg-zinc-900/50 px-4 py-3">
                <input type="hidden" name="active" value="0">
                <input type="checkbox" name="active" value="1"
                    {{ old('active', $category?->active ?? true) ? 'checked' : '' }}
                    class="h-4 w-4 rounded border-zinc-600 bg-zinc-800 text-amber-500 focus:ring-amber-500/30">
                <span class="text-sm text-zinc-300">Categoria ativa</span>
            </label>
        </div>
    </div>
</div>
