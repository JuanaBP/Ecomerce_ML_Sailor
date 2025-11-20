<header class="bg-pink-600 dark:bg-gray-800 text-white py-3">

  <div class="container mx-auto flex justify-between items-center px-4">
    <!-- Enlaces a la izquierda -->
    <ul class="flex space-x-4 text-sm">
      <li>
        <a href="https://api.whatsapp.com/send/?phone=%2B59178416172&text=Mas%20informaci%C3%B3n&app_absent=0" target="_blank" class="hover:text-orange-400">
          <i class="fa fa-phone"></i> +591 78416172
        </a>
      </li>
      <li>
        <a href="mailto:empresa@gmail.com" class="hover:text-orange-400">
          <i class="fa fa-envelope"></i> empresa@gmail.com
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

  <div class="main-content flex-1 bg-pink-100 dark:bg-gray-800 border-black">
    <!-- Encabezado -->
    <div class="w-full text-gray-700 bg-pink-500 dark:text-red-200 dark:bg-red-800">

      <div x-data="{ open: false }" class="flex flex-col max-w-screen-xl px-4 mx-auto md:items-center md:justify-between md:flex-row md:px-6 lg:px-8">
        <!-- Logo -->
        <div class="flex items-center justify-between p-4 bg-pink-500 dark:bg-red-800">

          <img src="{{ asset('./img/icono.png') }}" alt="empresa" class="w-40">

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
          <a href="#" id="sendPushNotification"  class="flex items-center gap-2 px-4 py-2 text-sm font-semibold text-gray-800 bg-gray-200 rounded-lg transition-all duration-300 hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-400 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">
            <i class="fa fa-bell"></i> Notificación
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
              <i class="fa fa-user"></i>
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
  </div>
</header>

