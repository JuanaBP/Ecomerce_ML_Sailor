<div id="contenedorPrincipal" class="w-full min-h-screen flex flex-col">
  @yield('content')

  <div class="hidden invisible w-0 h-0"></div> <!-- Elemento auxiliar para evitar problemas de diseño -->
</div>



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
  @yield('css')

  @yield('js')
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

        document.body.style.backgroundImage = `url('${modo === 'dia' ? 'URL_DE_TU_IMAGEN_DIURNA' : 'URL_DE_TU_IMAGEN_NOCTURNA'}')`;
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
            fondo = 'url("https://c4.wallpaperflare.com/wallpaper/908/707/650/venezia-canal-grande-wallpaper-preview.jpg")';
            tipografia = "font-comic text-blue-600";
            estilosAdicionales = "p-8 border-4 border-blue-300 rounded-lg";
            break;
          case "jóvenes":
            fondo = 'url("https://c4.wallpaperflare.com/wallpaper/391/674/349/grande-oceano-ola-wallpaper-preview.jpg")';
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
        contenedorPrincipal.className = `h-screen w-full transition-all duration-500 ${tipografia} ${estilosAdicionales}`;
      }
    });

  </script>

  <style>
    @import url("https://fonts.googleapis.com/css2?family=Comic+Neue:wght@700&family=Inter:wght@400;700&display=swap");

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


