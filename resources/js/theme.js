/**
 * ============================================
 * GERENCIADOR DE TEMA CLARO/ESCURO
 * ============================================
 * 
 * Gerencia alternância de tema entre light/dark com:
 * - Persistência em localStorage
 * - Detecção de preferência do sistema
 * - Alternância sem recarregar página
 * - Sincronização entre abas do navegador
 */

class ThemeManager {
  constructor() {
    this.lightMode = 'light';
    this.darkMode = 'dark';
    this.storageKey = 'lasercraft-theme';
    this.systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    
    this.init();
  }

  /**
   * Inicializa o gerenciador de tema
   */
  init() {
    // Restaurar tema salvo ou usar preferência do sistema
    const savedTheme = this.getSavedTheme();
    const themeToApply = savedTheme || (this.systemPrefersDark ? this.darkMode : this.lightMode);
    
    this.setTheme(themeToApply, false); // false = não salvar novamente
    
    // Detectar mudanças de preferência do sistema
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
      if (!this.getSavedTheme()) {
        this.setTheme(e.matches ? this.darkMode : this.lightMode, false);
      }
    });
    
    // Sincronizar com outras abas
    window.addEventListener('storage', (e) => {
      if (e.key === this.storageKey && e.newValue) {
        this.setTheme(e.newValue, false);
      }
    });
    
    // Disparar evento customizado ao iniciar
    this.dispatchThemeChangeEvent(themeToApply);
  }

  /**
   * Define o tema e salva no localStorage
   * @param {string} theme - 'light' ou 'dark'
   * @param {boolean} save - Se deve salvar no localStorage
   */
  setTheme(theme, save = true) {
    const validTheme = [this.lightMode, this.darkMode].includes(theme) 
      ? theme 
      : this.darkMode;

    // Aplicar classe ao elemento html
    if (validTheme === this.lightMode) {
      document.documentElement.classList.add('light');
      document.documentElement.classList.remove('dark');
    } else {
      document.documentElement.classList.remove('light');
      document.documentElement.classList.add('dark');
    }

    // Atualizar atributo data para uso em CSS/JS
    document.documentElement.setAttribute('data-theme', validTheme);

    // Salvar preferência
    if (save) {
      localStorage.setItem(this.storageKey, validTheme);
    }

    // Atualizar elementos UI (toggle buttons)
    this.updateToggleUI(validTheme);

    // Disparar evento customizado
    this.dispatchThemeChangeEvent(validTheme);
  }

  /**
   * Alterna entre light e dark mode
   */
  toggle() {
    const currentTheme = this.getCurrentTheme();
    const newTheme = currentTheme === this.darkMode ? this.lightMode : this.darkMode;
    this.setTheme(newTheme, true);
  }

  /**
   * Retorna o tema atualmente ativo
   * @returns {string} 'light' ou 'dark'
   */
  getCurrentTheme() {
    return document.documentElement.classList.contains('light') 
      ? this.lightMode 
      : this.darkMode;
  }

  /**
   * Retorna o tema salvo no localStorage
   * @returns {string|null}
   */
  getSavedTheme() {
    return localStorage.getItem(this.storageKey);
  }

  /**
   * Verifica se está em light mode
   * @returns {boolean}
   */
  isLightMode() {
    return this.getCurrentTheme() === this.lightMode;
  }

  /**
   * Verifica se está em dark mode
   * @returns {boolean}
   */
  isDarkMode() {
    return this.getCurrentTheme() === this.darkMode;
  }

  /**
   * Atualiza elementos UI do toggle
   * @param {string} theme
   */
  updateToggleUI(theme) {
    const toggles = document.querySelectorAll('[data-theme-toggle]');
    
    toggles.forEach(toggle => {
      const isActive = toggle.getAttribute('data-theme-toggle') === theme;
      
      if (isActive) {
        toggle.classList.add('active');
        toggle.setAttribute('aria-pressed', 'true');
      } else {
        toggle.classList.remove('active');
        toggle.setAttribute('aria-pressed', 'false');
      }
    });

    // Atualizar ícones de toggles individuais
    const themeButton = document.getElementById('theme-toggle-button');
    if (themeButton) {
      const icon = themeButton.querySelector('[data-theme-icon]');
      if (icon) {
        if (theme === this.lightMode) {
          icon.innerHTML = '☀️'; // Sun para light mode
          icon.setAttribute('aria-label', 'Trocar para modo escuro');
        } else {
          icon.innerHTML = '🌙'; // Moon para dark mode
          icon.setAttribute('aria-label', 'Trocar para modo claro');
        }
      }
    }
  }

  /**
   * Dispara evento customizado quando tema muda
   * @param {string} theme
   */
  dispatchThemeChangeEvent(theme) {
    const event = new CustomEvent('themechange', {
      detail: {
        theme: theme,
        isLight: theme === this.lightMode,
        isDark: theme === this.darkMode,
      }
    });
    document.dispatchEvent(event);
  }

  /**
   * Reseta para preferência do sistema
   */
  resetToSystemPreference() {
    localStorage.removeItem(this.storageKey);
    const theme = this.systemPrefersDark ? this.darkMode : this.lightMode;
    this.setTheme(theme, false);
  }
}

// Inicializar quando DOM estiver pronto
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', () => {
    window.themeManager = new ThemeManager();
  });
} else {
  window.themeManager = new ThemeManager();
}

// Exportar para uso em módulos
if (typeof module !== 'undefined' && module.exports) {
  module.exports = ThemeManager;
}
