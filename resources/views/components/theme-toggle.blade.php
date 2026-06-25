{{-- Componente Theme Toggle - Alterna entre Light/Dark Mode --}}
<button 
  id="theme-toggle-button"
  class="inline-flex items-center justify-center gap-2 rounded-lg border px-3 py-2 text-sm font-medium transition"
  style="
    border-color: var(--color-border-secondary);
    color: var(--color-text-secondary);
    cursor: pointer;
  "
  onclick="if(window.themeManager) window.themeManager.toggle();"
  onmouseover="this.style.borderColor = 'var(--color-accent-light)'; this.style.color = 'var(--color-accent-light)';"
  onmouseout="this.style.borderColor = 'var(--color-border-secondary)'; this.style.color = 'var(--color-text-secondary)';"
  title="Alternar tema claro/escuro"
  aria-label="Alternar tema">
  
  <span data-theme-icon class="no-theme-transition">🌙</span>
  <span class="hidden sm:inline text-xs font-semibold">Tema</span>
</button>

<style>
  #theme-toggle-button {
    cursor: pointer;
  }

  #theme-toggle-button:hover {
    border-color: var(--color-accent-light);
    color: var(--color-accent-light);
  }

  #theme-toggle-button:active {
    transform: scale(0.95);
  }

  #theme-toggle-button [data-theme-icon] {
    font-size: 1.2em;
  }
</style>
