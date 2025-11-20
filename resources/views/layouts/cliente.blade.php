@extends('componentes.footer')
@extends('componentes.card')
@extends('componentes.head')
@extends('componentes.header')

{{-- LISTA WELCOME --}}


<!DOCTYPE html>
<html lang="es">

<?php
    $dato = DB::table('configurations')
        ->where('id', 1)
        ->first(); ?>
<title>@yield('title') - {{ $dato->razon_social }}</title>

<body class="bg-white dark:bg-black text-gray-900 dark:text-gray-100 transition-colors duration-300">

  {{-- <header class="bg-gray-900 dark:bg-gray-800 text-white py-3">
    <div class="container mx-auto flex justify-between items-center px-4">
      <!-- Enlaces a la izquierda -->
      <ul class="flex space-x-4 text-sm">
        <li>
          <a href="https://api.whatsapp.com/send/?phone=%2B59178416172&text=Mas%20informaci%C3%B3n&app_absent=0" target="_blank" class="hover:text-orange-400">
            <i class="fa fa-phone"></i> +591 78416172
          </a>
        </li>
        <li>
          <a href="mailto:sailormoonscz@gmail.com" class="hover:text-orange-400">
            <i class="fa fa-envelope"></i> sailosmoon@gmail.com
          </a>
        </li>
        <li>
          <a href="#" class="hover:text-orange-400">
            <i class="fa fa-map-marker"></i> Dirección
          </a>
        </li>
      </ul>

      <!-- Enlaces a la derecha -->
      <ul class="flex space-x-4 text-sm">
        @guest
        <li><a href="{{ route('login') }}" class="hover:text-orange-400"><i class="fa fa-sign-in"></i> Iniciar</a></li>
  <li><a href="{{ route('register') }}" class="hover:text-orange-400"><i class="fa fa-user-plus"></i> Registrar</a></li>
  @else
  @can('Panel')
  <li><a href="{{ route('inicio') }}" class="hover:text-orange-400"><i class="fa fa-tachometer"></i> Panel</a></li>
  @endcan
  <li>
    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="hover:text-orange-400">
      <i class="fa fa-power-off"></i> Cerrar Sesión
    </a>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
  </li>
  @endguest
  </ul>
  </div>
  </header> --}}

  {{-- <div class="bg-gray-100 dark:bg-gray-900 py-4">
    <div class="container mx-auto flex justify-between items-center px-4">
      <!-- Logo -->
      <div>
        <img src="{{ asset('img/icono.png') }}" alt="SAILOR MOON SCZ" class="w-40">
  </div>

  <!-- Usuario y Carrito -->
  <div class="flex items-center space-x-4">
    <a href="#" id="sendPushNotification" class="hover:text-orange-400"><i class="fa fa-bell"></i> Notificación</a>
    <a href="" class="hover:text-orange-400"><i class="fa fa-shopping-cart"></i> Carrito</a>
    @can('deseos')
    <a href="{{ route('deseos.index') }}" class="hover:text-orange-400"><i class="fa fa-heart"></i> Deseos</a>
    @endcan
    @auth
    <a href="" class="hover:text-orange-400"><i class="fa fa-user"></i> Perfil</a>
    @endauth
  </div>
  </div>
  </div> --}}



  {{-- <div class="main-content flex-1 bg-gray-100 dark:bg-gray-800 border-black">
    <!-- Encabezado -->
    <div class="w-full text-gray-700 bg-red-600 dark:text-red-200 dark:bg-red-800">
      <div x-data="{ open: false }" class="flex flex-col max-w-screen-xl px-4 mx-auto md:items-center md:justify-between md:flex-row md:px-6 lg:px-8">
        <!-- Logo -->
        <div class="flex items-center justify-between p-4 bg-red-600 dark:bg-red-800">
          <a href="{{ route('home') }}" class="text-2xl font-semibold tracking-widest text-white uppercase focus:outline-none focus:shadow-outline">
  {{ $dato->razon_social }}
  </a>
  <!-- Botón para abrir el menú en dispositivos pequeños -->
  <button @click="open = !open" class="md:hidden focus:outline-none">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
    </svg>
  </button>
  </div>

  <!-- Navegación -->
  <nav :class="{ 'flex': open, 'hidden': !open }" class="flex-col hidden md:flex md:flex-row md:items-center md:space-x-4">

    <!-- Enlaces de navegación mejorados -->
    <a href="{{ route('cliente.deseo.showD') }}" class="flex items-center gap-2 px-4 py-2 text-sm font-semibold text-gray-800 bg-gray-200 rounded-lg transition-all duration-300 hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-400 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">
      <i class="fas fa-heart"></i> Deseo
    </a>

    <a href="{{ route('cliente.carrito.showC') }}" class="flex items-center gap-2 px-4 py-2 text-sm font-semibold text-gray-800 bg-gray-200 rounded-lg transition-all duration-300 hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-400 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">
      <i class="fas fa-shopping-cart"></i> Carrito
    </a>

    <a href="{{ route('cliente.pedidos.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm font-semibold text-gray-800 bg-gray-200 rounded-lg transition-all duration-300 hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-400 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">
      <i class="fas fa-box"></i> Pedidos
    </a>


    <!-- Botón de alternar tema -->
    <button id="theme-toggle" class="p-3 bg-gray-200 rounded-full shadow-md dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors duration-300">
      <span id="theme-toggle-light-icon" class="hidden">🌜</span>
      <span id="theme-toggle-dark-icon">🌞</span>
    </button>

    <div class="relative" x-data="{ open: false }">
      <!-- Botón de configuración -->
      <button @click="open = !open" class="flex items-center px-4 py-2 text-sm font-semibold text-gray-800 bg-gray-200 rounded-lg transition-all duration-300 hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-400 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">
        Configuración
        <svg :class="{ 'rotate-180': open, 'rotate-0': !open }" class="w-4 h-4 ml-2 transition-transform duration-200 transform">
          <path fill="currentColor" fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
        </svg>
      </button>

      <!-- Menú desplegable -->
      <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-gray-100 rounded-lg shadow-lg dark:bg-gray-900 overflow-hidden transition-all duration-300">

        <button id="cambiarModo" class="w-full px-4 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-200 dark:text-gray-200 dark:hover:bg-gray-700 transition-all">
          🌙/☀️ Cambiar Modo
        </button>
        <button id="aumentarLetra" class="w-full px-4 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-200 dark:text-gray-200 dark:hover:bg-gray-700 transition-all">
          🔍 Aumentar Letra
        </button>
        <button id="disminuirLetra" class="w-full px-4 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-200 dark:text-gray-200 dark:hover:bg-gray-700 transition-all">
          🔎 Disminuir Letra
        </button>
        <button id="modoniños" class="w-full px-4 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-200 dark:text-gray-200 dark:hover:bg-gray-700 transition-all">
          👶 Modo Niños
        </button>
        <button id="modojovenes" class="w-full px-4 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-200 dark:text-gray-200 dark:hover:bg-gray-700 transition-all">
          🧑 Modo Jóvenes
        </button>
        <button id="normal" class="w-full px-4 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-200 dark:text-gray-200 dark:hover:bg-gray-700 transition-all">
          👨 Modo Adulto
        </button>
      </div>
    </div>

    <!-- Menú desplegable de usuario -->
    <div class="relative" x-data="{ open: false }">
      <button @click="open = !open" class="flex items-center px-4 py-2 text-sm font-semibold text-white bg-transparent rounded-lg hover:bg-white hover:text-black dark:text-red-200 dark:hover:bg-gray-700">
        {{ Auth::user()->name }}
        <svg :class="{ 'rotate-180': open, 'rotate-0': !open }" class="w-4 h-4 ml-1 transition-transform duration-200 transform">
          <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
        </svg>
      </button>
      <div x-show="open" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg dark:bg-gray-800">
        <a href="{{ route('cliente.perfil') }}" class="block px-4 py-2 text-sm font-semibold text-gray-900 rounded-lg dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-600">
          Perfil
        </a>
        <a href="{{ route('cliente.changePassword') }}" class="block px-4 py-2 text-sm font-semibold text-gray-900 rounded-lg dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-600">
          Cambiar Contraseña
        </a>
        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="block px-4 py-2 text-sm font-semibold text-gray-900 rounded-lg dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-600">
          Logout
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
          @csrf
        </form>
      </div>
    </div>
  </nav>
  </div>
  </div>
  </div> --}}


  {{-- <div id="contenedorPrincipal" class="main-content flex-1 bg-gray-100 dark:bg-gray-800 border-black">
    @yield('content')
    
    <div>
      <link rel="stylesheet" href="https://unpkg.com/tailwindcss@2.2.19/dist/tailwind.min.css" />
      <link href="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.css" rel="stylesheet" />
      <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>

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
      </head>
    </div>
      <!-- Footer -->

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

    </style> --}}


</body>
</html>
