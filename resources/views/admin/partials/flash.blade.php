@if (session('success'))
    <div class="mb-6 rounded-xl border px-4 py-3 text-sm" 
         style="border-color: var(--color-success); background-color: var(--color-success-bg); color: var(--color-success-text);">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="mb-6 rounded-xl border px-4 py-3 text-sm" 
         style="border-color: var(--color-error); background-color: var(--color-error-bg); color: var(--color-error-text);">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-6 rounded-xl border px-4 py-3 text-sm" 
         style="border-color: var(--color-error); background-color: var(--color-error-bg); color: var(--color-error-text);">
        <p class="font-medium">Corrija os erros abaixo:</p>
        <ul class="mt-2 list-inside list-disc space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif