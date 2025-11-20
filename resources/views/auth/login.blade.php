@extends('layouts.app')

@section('content')
<!-- Boxicons CDN -->
<link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">


<?php
$configuracion = DB::table('configurations')->where('id', 1)->first();
$modo = isset($_COOKIE['modo']) ? $_COOKIE['modo'] : 'dia';
?>

<div class="min-h-screen bg-no-repeat bg-cover bg-center transition-all duration-500" style="background-image: url('{{ $modo === 'dia' ? 'https://media.revistagq.com/photos/6381a9de25640a99b05d87ef/16:9/w_2560%2Cc_limit/Shooping%2520and%2520style-227%25203.jpg' : 'https://media.revistagq.com/photos/6381a9de25640a99b05d87ef/16:9/w_2560%2Cc_limit/Shooping%2520and%2520style-227%25203.jpg' }}');
    filter: brightness({{ $modo === 'dia' ? '100%' : '70%' }});">

  <div class="flex justify-center items-center min-h-screen">
    <div class="relative w-full sm:w-2/3 md:w-1/2 lg:w-1/3 bg-white dark:bg-gray-900 bg-opacity-80 backdrop-blur-md p-8 rounded-3xl shadow-xl transition-all duration-500">

      <!-- Botón de cambio de modo -->
      <div class="flex justify-end">
        <button id="cambiarModo" class="px-4 py-2 mb-4 text-white bg-gray-800 rounded-lg shadow-md transition-all duration-300 hover:bg-gray-600 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2 flex items-center">
          <i id="iconoModo" class="bx bx-moon text-lg mr-2"></i> Ajuste de Brillo

        </button>
      </div>


      <!-- Formulario de inicio de sesión -->
      <form method="POST" action="{{ route('login') }}" class="flex flex-col">
        @csrf
        <div class="mb-6 text-center">
          <span class="text-sm text-gray-700 dark:text-gray-300">Bienvenido a {{ $configuracion->razon_social }} Online</span>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-200">Inicia Sesión</h1>
        </div>

        <!-- Correo electrónico -->
        <div class="mb-4">
          <label for="email" class="block text-sm text-gray-700 dark:text-gray-300">Correo Electrónico</label>
          <input id="email" type="email" name="email" class="w-full px-4 py-2 border-2 rounded-md text-sm focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:text-gray-200 @error('email') border-red-500 @enderror" placeholder="Ingresa tu correo" value="{{ old('email') }}" required autocomplete="email" autofocus>
          @error('email')
          <span class="text-sm text-red-600">{{ $message }}</span>
          @enderror
        </div>

        <!-- Contraseña -->
        <div class="mb-6">
          <label for="password" class="block text-sm text-gray-700 dark:text-gray-300">Contraseña</label>
          <input id="password" type="password" name="password" class="w-full px-4 py-2 border-2 rounded-md text-sm focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:text-gray-200 @error('password') border-red-500 @enderror" placeholder="Ingresa tu contraseña" required autocomplete="current-password">
          @error('password')
          <span class="text-sm text-red-600">{{ $message }}</span>
          @enderror
        </div>

        <!-- Opciones adicionales -->
        <div class="flex justify-between items-center mb-6">
          <div class="flex items-center">
            <input id="remember" type="checkbox" name="remember" class="form-check-input" {{ old('remember') ? 'checked' : '' }}>
            <label for="remember" class="ml-2 text-sm text-gray-700 dark:text-gray-300">Recuérdame</label>
          </div>
          @if (Route::has('password.request'))
          <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:underline">
            ¿Olvidaste tu contraseña?
          </a>
          @endif
        </div>

        <!-- Botón de inicio de sesión -->
        <button type="submit" class="w-full py-2 bg-red-600 text-white rounded-md shadow-md hover:bg-red-500 focus:outline-none focus:ring-2 focus:ring-red-400 focus:ring-offset-2 transition duration-200">
          Iniciar Sesión
        </button>

        <!-- Enlace para registrarse -->
        <p class="mt-4 text-center text-gray-700 dark:text-gray-300">
          ¿No tienes cuenta?
          <a href="{{ route('register') }}" class="text-blue-600 font-semibold hover:underline">
            Crear Cuenta
          </a>
        </p>
      </form>
    </div>
  </div>
</div>

@yield('js')
<script>
  document.addEventListener("DOMContentLoaded", function() {
    const btnModo = document.getElementById("cambiarModo");
    const iconoModo = document.getElementById("iconoModo");

    function actualizarModo() {
      const modoActual = localStorage.getItem("modo") || "dia";
      if (modoActual === "noche") {
        document.documentElement.classList.add("dark");
        iconoModo.classList.replace("bx-moon", "bx-sun");
      } else {
        document.documentElement.classList.remove("dark");
        iconoModo.classList.replace("bx-sun", "bx-moon");
      }
    }

    btnModo.addEventListener("click", function() {
      const nuevoModo = document.documentElement.classList.contains("dark") ? "dia" : "noche";
      localStorage.setItem("modo", nuevoModo);
      actualizarModo();
    });

    actualizarModo();
  });

</script>

@endsection
