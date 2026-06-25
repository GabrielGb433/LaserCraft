@php
    $category = $category ?? null;
@endphp

<div class="space-y-6">
    <div>
        <label for="name" class="mb-2 block text-sm font-medium" style="color: var(--color-text-secondary);">Nome *</label>
        <input type="text" name="name" id="name" value="{{ old('name', $category?->name) }}" required
            class="w-full rounded-xl border px-4 py-2.5 focus:outline-none focus:ring-2 transition"
            style="
              border-color: var(--color-border-secondary);
              background-color: var(--color-bg-secondary);
              color: var(--color-text-primary);
            "
            onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
            onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';">
        @error('name')
            <p class="mt-1 text-sm" style="color: var(--color-error-text);">{{ $message }}</p>
        @enderror
    </div>

    @if ($category)
        <div>
            <label for="slug" class="mb-2 block text-sm font-medium" style="color: var(--color-text-secondary);">Slug</label>
            <input type="text" name="slug" id="slug" value="{{ old('slug', $category->slug) }}"
                class="w-full rounded-xl border px-4 py-2.5 focus:outline-none focus:ring-2 transition"
                style="
                  border-color: var(--color-border-secondary);
                  background-color: var(--color-bg-secondary);
                  color: var(--color-text-primary);
                "
                onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
                onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';">
            <p class="mt-1 text-xs" style="color: var(--color-text-quaternary);">Deixe em branco para regenerar ao alterar o nome.</p>
            @error('slug')
                <p class="mt-1 text-sm" style="color: var(--color-error-text);">{{ $message }}</p>
            @enderror
        </div>
    @endif

    <div>
        <label for="description" class="mb-2 block text-sm font-medium" style="color: var(--color-text-secondary);">Descrição</label>
        <textarea name="description" id="description" rows="4"
            class="w-full rounded-xl border px-4 py-2.5 focus:outline-none focus:ring-2 transition"
            style="
              border-color: var(--color-border-secondary);
              background-color: var(--color-bg-secondary);
              color: var(--color-text-primary);
            "
            onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
            onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';">{{ old('description', $category?->description) }}</textarea>
        @error('description')
            <p class="mt-1 text-sm" style="color: var(--color-error-text);">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="image" class="mb-2 block text-sm font-medium" style="color: var(--color-text-secondary);">Imagem (caminho/URL)</label>
        <input type="text" name="image" id="image" value="{{ old('image', $category?->image) }}"
            placeholder="ex: categories/decoracao.jpg"
            class="w-full rounded-xl border px-4 py-2.5 focus:outline-none focus:ring-2 transition"
            style="
              border-color: var(--color-border-secondary);
              background-color: var(--color-bg-secondary);
              color: var(--color-text-primary);
            "
            onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
            onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';">
        @error('image')
            <p class="mt-1 text-sm" style="color: var(--color-error-text);">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid gap-6 sm:grid-cols-2">
        <div>
            <label for="order" class="mb-2 block text-sm font-medium" style="color: var(--color-text-secondary);">Ordem</label>
            <input type="number" name="order" id="order" min="0" value="{{ old('order', $category?->order ?? 0) }}"
                class="w-full rounded-xl border px-4 py-2.5 focus:outline-none focus:ring-2 transition"
                style="
                  border-color: var(--color-border-secondary);
                  background-color: var(--color-bg-secondary);
                  color: var(--color-text-primary);
                "
                onfocus="this.style.borderColor = 'var(--color-accent-light)'; this.style.boxShadow = '0 0 0 3px var(--color-accent-bg-light)';"
                onblur="this.style.borderColor = 'var(--color-border-secondary)'; this.style.boxShadow = '';">
            @error('order')
                <p class="mt-1 text-sm" style="color: var(--color-error-text);">{{ $message }}</p>
            @enderror
        </div>
        <div class="flex items-end">
            <label class="flex w-full cursor-pointer items-center gap-3 rounded-xl border px-4 py-3 transition" style="border-color: var(--color-border-secondary); background-color: var(--color-bg-secondary);">
                <input type="hidden" name="active" value="0">
                <input type="checkbox" name="active" value="1"
                    {{ old('active', $category?->active ?? true) ? 'checked' : '' }}
                    class="h-4 w-4 rounded"
                    style="border-color: var(--color-border-secondary); background-color: var(--color-bg-tertiary); accent-color: var(--color-accent-primary);">
                <span class="text-sm" style="color: var(--color-text-secondary);">Categoria ativa</span>
            </label>
        </div>
    </div>
</div>
