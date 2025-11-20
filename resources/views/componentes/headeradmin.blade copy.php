<header
  class="fixed top-5 left-0 w-full z-50 bg-gray-900/80 backdrop-blur-sm text-white py-4 shadow-lg transition-all duration-300">
  <div class="container mx-auto flex items-center justify-between px-4 sm:px-6">
    <h1 class="text-xl font-bold text-white transition-all">
      <span class="bg-gradient-to-r from-blue-400 to-purple-500 bg-clip-text text-transparent">Bienvenido</span>
    </h1>
    <div class="flex items-center space-x-3 sm:space-x-4">
      <button id="theme-toggle"
        class="p-2 bg-gray-800 dark:bg-gray-600 rounded-full hover:bg-gray-700 dark:hover:bg-gray-500 transition-colors duration-300">
        <span id="theme-toggle-light-icon" class="hidden">🌜</span>
        <span id="theme-toggle-dark-icon">🌞</span>
      </button>

      <div x-data="{ open: false }" class="relative">
        <button @click="open = !open"
          class="flex items-center px-4 py-2 text-sm font-semibold bg-gray-800 dark:bg-gray-600 rounded-lg hover:bg-gray-700 dark:hover:bg-gray-500 transition">
          Configuración
          <svg :class="{ 'rotate-180': open, 'rotate-0': !open }" class="w-4 h-4 ml-2 transition-transform">
            <path fill="currentColor" fill-rule="evenodd"
              d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
              clip-rule="evenodd"></path>
          </svg>
        </button>

        <div x-show="open" @click.away="open = false"
          class="absolute right-0 mt-2 w-48 bg-gray-100 dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden transition-all">
          <button id="cambiarModo"
            class="block px-4 py-2 text-sm text-gray-900 dark:text-white hover:bg-gray-200 dark:hover:bg-gray-700">🌙/☀️
            Cambiar Modo</button>
          <button id="aumentarLetra"
            class="block px-4 py-2 text-sm text-gray-900 dark:text-white hover:bg-gray-200 dark:hover:bg-gray-700">🔍
            Aumentar Letra</button>
          <button id="disminuirLetra"
            class="block px-4 py-2 text-sm text-gray-900 dark:text-white hover:bg-gray-200 dark:hover:bg-gray-700">🔎
            Disminuir Letra</button>
          <button id="modoniños"
            class="block px-4 py-2 text-sm text-gray-900 dark:text-white hover:bg-gray-200 dark:hover:bg-gray-700">👶
            Modo Niños</button>
          <button id="modojovenes"
            class="block px-4 py-2 text-sm text-gray-900 dark:text-white hover:bg-gray-200 dark:hover:bg-gray-700">🧑
            Modo Jóvenes</button>
          <button id="normal"
            class="block px-4 py-2 text-sm text-gray-900 dark:text-white hover:bg-gray-200 dark:hover:bg-gray-700">👨
            Modo Adulto</button>
        </div>
      </div>
    </div>
  </div>
</header>

@yield('js')
<script>
// Configuración inicial del modo oscuro basado en las preferencias del usuario
if (
  localStorage.getItem("theme") === "dark" ||
  (!("theme" in localStorage) && window.matchMedia("(prefers-color-scheme: dark)").matches)
) {
  document.documentElement.classList.add("dark");
} else {
  document.documentElement.classList.remove("dark");
}
</script>

<!-- Script para alternar entre modos -->
<script>
const themeToggle = document.getElementById("theme-toggle");
const lightIcon = document.getElementById("theme-toggle-light-icon");
const darkIcon = document.getElementById("theme-toggle-dark-icon");

// Actualizar el icono según el modo actual
function updateIcons() {
  if (document.documentElement.classList.contains("dark")) {
    lightIcon.classList.remove("hidden");
    darkIcon.classList.add("hidden");
  } else {
    lightIcon.classList.add("hidden");
    darkIcon.classList.remove("hidden");
  }
}

themeToggle.addEventListener("click", () => {
  // Alternar modo
  document.documentElement.classList.toggle("dark");
  // Guardar preferencia en localStorage
  if (document.documentElement.classList.contains("dark")) {
    localStorage.setItem("theme", "dark");
  } else {
    localStorage.setItem("theme", "light");
  }
  updateIcons();
});

// Inicializar iconos
updateIcons();
</script>

<script>
document.addEventListener("DOMContentLoaded", function() {
  const botonCambiarModo = document.getElementById('cambiarModo');
  const horaActual = new Date().getHours();
  let modoActual = localStorage.getItem('modo') || (horaActual >= 19 || horaActual < 7) ? 'noche' : 'dia';
  aplicarModo(modoActual);

  botonCambiarModo.addEventListener('click', function() {
    modoActual = modoActual === 'dia' ? 'noche' : 'dia';
    localStorage.setItem('modo', modoActual);
    aplicarModo(modoActual);
  });

  function aplicarModo(modo) {

    document.body.style.backgroundImage =
      `url('${modo === 'dia' ? 'URL_DE_TU_IMAGEN_DIURNA' : 'URL_DE_TU_IMAGEN_NOCTURNA'}')`;
    document.body.style.filter = `brightness(${modo === 'dia' ? '100%' : '70%'})`;
  }
});

document.addEventListener("DOMContentLoaded", function() {
  const botonCambiarModo = document.getElementById('cambiarModo');
  const botonAumentarLetra = document.getElementById('aumentarLetra');
  const botonDisminuirLetra = document.getElementById('disminuirLetra');
  let contrasteActual = localStorage.getItem('contraste') || 'normal';
  let tamanioLetraActual = localStorage.getItem('tamanioLetra') || '16px';

  aplicarContraste(contrasteActual);
  aplicarTamanioLetra(tamanioLetraActual);

  botonCambiarModo.addEventListener('click', function() {
    contrasteActual = contrasteActual === 'normal' ? 'alto' : 'normal';
    localStorage.setItem('contraste', contrasteActual);
    aplicarContraste(contrasteActual);
  });

  botonAumentarLetra.addEventListener('click', function() {
    tamanioLetraActual = aumentarTamanioLetra(tamanioLetraActual);
    localStorage.setItem('tamanioLetra', tamanioLetraActual);
    aplicarTamanioLetra(tamanioLetraActual);
  });

  botonDisminuirLetra.addEventListener('click', function() {
    tamanioLetraActual = disminuirTamanioLetra(tamanioLetraActual);
    localStorage.setItem('tamanioLetra', tamanioLetraActual);
    aplicarTamanioLetra(tamanioLetraActual);
  });

  function aplicarContraste(contraste) {
    document.body.classList.toggle('alto-contraste', contraste === 'alto');
  }

  function aumentarTamanioLetra(tamanioActual) {
    const tamanioNumerico = parseInt(tamanioActual);
    return `${tamanioNumerico + 2}px`;
  }

  function disminuirTamanioLetra(tamanioActual) {
    const tamanioNumerico = parseInt(tamanioActual);
    return `${Math.max(tamanioNumerico - 2, 12)}px`;
  }

  function aplicarTamanioLetra(tamanio) {
    document.body.style.fontSize = tamanio;
  }
});
</script>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const contenedorPrincipal = document.getElementById("contenedorPrincipal");
  const botonModoNinos = document.getElementById("modoniños");
  const botonModoJovenes = document.getElementById("modojovenes");
  const botonModoNormal = document.getElementById("normal");

  // Configuración inicial del modo
  const modoActual = localStorage.getItem("modoFondo") || "normal";
  actualizarEstilos(modoActual);

  // Asignar eventos a los botones
  botonModoNinos.addEventListener("click", () => cambiarModo("niños"));
  botonModoJovenes.addEventListener("click", () => cambiarModo("jóvenes"));
  botonModoNormal.addEventListener("click", () => cambiarModo("normal"));

  function cambiarModo(modo) {
    localStorage.setItem("modoFondo", modo);
    actualizarEstilos(modo);
  }

  function actualizarEstilos(modo) {
    let fondo, tipografia, estilosAdicionales;
    switch (modo) {
      case "niños":
        fondo =
          'url("https://c4.wallpaperflare.com/wallpaper/908/707/650/venezia-canal-grande-wallpaper-preview.jpg")';
        tipografia = "font-comic text-blue-600";
        estilosAdicionales = "p-8 border-4 border-blue-300 rounded-lg";
        break;
      case "jóvenes":
        fondo =
        'url("https://c4.wallpaperflare.com/wallpaper/391/674/349/grande-oceano-ola-wallpaper-preview.jpg")';
        tipografia = "font-sans text-green-700";
        estilosAdicionales = "p-6 border-2 border-green-400 rounded-md";
        break;
      default:
        fondo = "none";
        tipografia = "font-serif text-gray-800";
        estilosAdicionales = "p-4 border border-gray-300 rounded";
    }

    // Aplicar fondo
    contenedorPrincipal.style.backgroundImage = fondo;
    contenedorPrincipal.style.backgroundSize = "cover";
    contenedorPrincipal.style.backgroundPosition = "center";
    contenedorPrincipal.style.backgroundRepeat = "no-repeat";

    // Aplicar estilos adicionales
    contenedorPrincipal.className =
      `h-screen w-full transition-all duration-500 ${tipografia} ${estilosAdicionales}`;
  }
});
</script>
@yield('css')

<style>
@import url("https://fonts.googleapis.com/css2?family=Comic+Neue:wght@700&family=Inter:wght@400;700&display=swap");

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

/* Estilos para alto contraste */
.alto-contraste {
  --tw-bg-opacity: 1;
  background-color: rgb(0 0 0 / var(--tw-bg-opacity)) !important;
  color: rgb(255 255 255 / var(--tw-text-opacity)) !important;
}

.alto-contraste button {
  border: 2px solid yellow !important;
}

/* Tipografías personalizadas */
.font-comic {
  font-family: "Comic Neue", cursive;
}

.font-sans {
  font-family: "Inter", sans-serif;
}

.font-serif {
  font-family: serif;
}
</style>