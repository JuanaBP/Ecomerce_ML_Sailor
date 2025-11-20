<header class="fixed top-6 left-0 w-full z-50 bg-gray-900/80 backdrop-blur-sm text-white py-4">
  <div class="container mx-auto flex items-center justify-between px-4 sm:px-6">
    <h1 class="text-xl font-bold text-white transition-all">
      <span class="bg-gradient-to-r from-blue-400 to-purple-500 bg-clip-text text-transparent">Bienvenido</span>
    </h1>


    <div class="flex items-center space-x-3 sm:space-x-4">
      <!-- Botón de tema -->
      <button id="theme-toggle" aria-label="Cambiar tema" class="p-2 bg-gray-700 hover:bg-gray-600 dark:bg-gray-600 dark:hover:bg-gray-500 rounded-full transition-all duration-200 transform hover:scale-105">
        <span id="theme-toggle-light-icon" class="hidden text-lg">🌙</span>
        <span id="theme-toggle-dark-icon" class="text-lg">☀️</span>
      </button>

      <!-- Menú desplegable -->
      <div x-data="{ open: false }" class="relative">
        <button @click="open = !open" aria-expanded="false" aria-haspopup="true" aria-label="Configuración" class="flex items-center px-4 py-2 text-sm font-medium bg-gray-700 hover:bg-gray-600 dark:bg-gray-600 dark:hover:bg-gray-500 rounded-lg transition-all duration-200">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
          </svg>
          Configuración
          <svg :class="{ 'rotate-180': open, 'rotate-0': !open }" class="w-4 h-4 ml-2 transition-transform duration-200">
            <path fill="currentColor" fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
          </svg>
        </button>

        <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="absolute right-0 mt-2 w-56 bg-white dark:bg-gray-800 rounded-lg shadow-xl overflow-hidden border border-gray-200 dark:border-gray-700 transition-all duration-200">
          <div class="py-1">
            <button id="cambiarModo" class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-150">
              <span class="mr-2">🌙</span> Cambiar Modo Día/Noche
            </button>
            <div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>
            <button id="aumentarLetra" class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-150">
              <span class="mr-2">➕</span> Aumentar Letra
            </button>
            <button id="disminuirLetra" class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-150">
              <span class="mr-2">➖</span> Disminuir Letra
            </button>
            <div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>
            <div class="px-3 py-1 text-xs font-semibold text-gray-500 dark:text-gray-400">Modos de visualización</div>
            <button id="modoniños" class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-150">
              <span class="mr-2">👶</span> Modo Niños
            </button>
            <button id="modojovenes" class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-150">
              <span class="mr-2">🧑</span> Modo Jóvenes
            </button>
            <button id="normal" class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-150">
              <span class="mr-2">👨</span> Modo Adulto
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>

<style>
  /* Efecto de transición suave para cambios de tema */
  html {
    scroll-behavior: smooth;
    transition: background-color 0.3s ease, color 0.3s ease;
  }

  /* Mejoras de accesibilidad para enfoque */
  button:focus {
    outline: none;
    ring: 2px;
    ring-offset-2: ;
    ring-color: rgba(59, 130, 246, 0.5);
  }

  /* Tipografías personalizadas */
  @import url("https://fonts.googleapis.com/css2?family=Comic+Neue:wght@700&family=Inter:wght@400;500;600;700&family=Noto+Serif:wght@400;700&display=swap");

  .font-comic {
    font-family: "Comic Neue", cursive;
  }

  .font-sans {
    font-family: "Inter", sans-serif;
  }

  .font-serif {
    font-family: "Noto Serif", serif;
  }

  /* Estilos para alto contraste */
  .alto-contraste {
    --tw-bg-opacity: 1;
    background-color: rgb(0 0 0 / var(--tw-bg-opacity)) !important;
    color: rgb(255 255 255 / var(--tw-text-opacity)) !important;
  }

  .alto-contraste button {
    border: 2px solid yellow !important;
  }

</style>

<script>
  // Configuración inicial del modo oscuro
  function initializeTheme() {
    const isDark = localStorage.getItem("theme") === "dark" ||
      (!("theme" in localStorage) && window.matchMedia("(prefers-color-scheme: dark)").matches);

    document.documentElement.classList.toggle("dark", isDark);
    updateIcons();
  }

  // Alternar tema
  document.getElementById("theme-toggle").addEventListener("click", () => {
    const isDark = document.documentElement.classList.toggle("dark");
    localStorage.setItem("theme", isDark ? "dark" : "light");
    updateIcons();
  });

  // Actualizar iconos del tema
  function updateIcons() {
    const isDark = document.documentElement.classList.contains("dark");
    document.getElementById("theme-toggle-light-icon").classList.toggle("hidden", !isDark);
    document.getElementById("theme-toggle-dark-icon").classList.toggle("hidden", isDark);
  }

  // Control de tamaño de fuente
  function manageFontSize() {
    let fontSize = localStorage.getItem("fontSize") || 16;

    document.getElementById("aumentarLetra").addEventListener("click", () => {
      fontSize = Math.min(parseInt(fontSize) + 2, 24);
      localStorage.setItem("fontSize", fontSize);
      document.documentElement.style.fontSize = `${fontSize}px`;
    });

    document.getElementById("disminuirLetra").addEventListener("click", () => {
      fontSize = Math.max(parseInt(fontSize) - 2, 12);
      localStorage.setItem("fontSize", fontSize);
      document.documentElement.style.fontSize = `${fontSize}px`;
    });

    if (fontSize) {
      document.documentElement.style.fontSize = `${fontSize}px`;
    }
  }

  // Modos de visualización
  function setupViewModes() {
    const modes = {
      "modoniños": {
        bg: "url('https://c4.wallpaperflare.com/wallpaper/908/707/650/venezia-canal-grande-wallpaper-preview.jpg')"

        , font: "font-comic"
        , color: "text-blue-600"
      }
      , "modojovenes": {
        bg: "url('https://c4.wallpaperflare.com/wallpaper/391/674/349/grande-oceano-ola-wallpaper-preview.jpg')"

        , font: "font-sans"
        , color: "text-green-700"
      }
      , "normal": {
        bg: "none"
        , font: "font-serif"
        , color: "text-gray-800 dark:text-gray-200"
      }
    };

    Object.keys(modes).forEach(id => {
      document.getElementById(id).addEventListener("click", () => {
        const mode = modes[id];
        localStorage.setItem("viewMode", id);
        applyViewMode(mode);
      });
    });

    // Aplicar modo guardado al cargar
    const savedMode = localStorage.getItem("viewMode");
    if (savedMode && modes[savedMode]) {
      applyViewMode(modes[savedMode]);
    }
  }

  function applyViewMode(mode) {
    const container = document.getElementById("contenedorPrincipal") || document.body;
    container.style.backgroundImage = mode.bg;
    container.style.backgroundSize = "cover";
    container.style.backgroundPosition = "center";
    container.className = `${mode.font} ${mode.color} transition-all duration-500`;
  }

  // Inicializar todo cuando el DOM esté listo
  document.addEventListener("DOMContentLoaded", () => {
    initializeTheme();
    manageFontSize();
    setupViewModes();

    // Configuración de alto contraste
    document.getElementById("cambiarModo").addEventListener("click", () => {
      document.body.classList.toggle("alto-contraste");
      localStorage.setItem("highContrast", document.body.classList.contains("alto-contraste"));
    });

    if (localStorage.getItem("highContrast") === "true") {
      document.body.classList.add("alto-contraste");
    }
  });

</script>
