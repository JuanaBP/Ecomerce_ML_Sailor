@extends('layouts.app')

@section('content')
<!-- Boxicons CDN -->
<link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">

@php
$configuracion = DB::table('configurations')->where('id', 1)->first();
@endphp

<div class="min-h-screen bg-no-repeat bg-cover bg-center flex items-center justify-center" style="background-image: url('https://source.unsplash.com/1600x900/?nature,abstract')">
  <div class="relative w-full sm:w-2/3 md:w-1/2 lg:w-1/3 bg-white dark:bg-gray-900 bg-opacity-80 backdrop-blur-md p-8 rounded-3xl shadow-xl transition-all duration-500">


    <!-- Botón de cambio de modo -->
    <div class="flex justify-end">
      <button id="cambiarModo" class="px-4 py-2 mb-4 text-white bg-gray-800 rounded-lg shadow-md transition-all duration-300 hover:bg-gray-600 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2 flex items-center">
        <i id="iconoModo" class="bx bx-moon text-lg mr-2"></i> Ajuste de Brillo

      </button>
    </div>


    <!-- Formulario de Registro -->
    <form class="flex flex-col" method="POST" action="{{ route('register') }}" autocomplete="off">

      <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-200 text-center">Registrarse</h1>
      @csrf

      <!-- Nombre -->
      <div class="mb-4">
        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nombre</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" required class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500 sm:text-sm dark:bg-gray-700 dark:text-white" placeholder="Ingresa tu nombre">
        @error('name')
        <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
      </div>

      <!-- Correo Electrónico -->
      <div class="mb-4">
        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Correo Electrónico</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500 sm:text-sm dark:bg-gray-700 dark:text-white" placeholder="Ingresa tu correo electrónico">
        @error('email')
        <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
      </div>

      <!-- Contraseña -->
      <div class="mb-4">
        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Contraseña</label>
        <input id="password" type="password" name="password" required class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500 sm:text-sm dark:bg-gray-700 dark:text-white" placeholder="Crea una contraseña">
        <span id="password-strength" class="text-sm"></span>
        @error('password')
        <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
      </div>

      <!-- Confirmación de Contraseña -->
      <div class="mb-6">
        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Confirmar Contraseña</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500 sm:text-sm dark:bg-gray-700 dark:text-white" placeholder="Repite tu contraseña">
      </div>

      <!-- Botón de Registro -->
      <button type="submit" class="w-full py-2 bg-red-600 text-white rounded-md shadow-md hover:bg-red-500 focus:outline-none focus:ring-2 focus:ring-red-400 focus:ring-offset-2 transition duration-200">
        Registrar
      </button>

      <!-- Enlace de Login -->
      <div class="mt-4 text-center">
        <p class="text-sm text-gray-600 dark:text-gray-400">
          ¿Ya tienes una cuenta?
          <a href="{{ route('login') }}" class="text-red-600 font-semibold hover:underline dark:text-red-400">
            Inicia sesión
          </a>
        </p>
      </div>
    </form>

  </div>
</div>

<script>
  document.getElementById('password').addEventListener('input', function() {
    const password = this.value;
    const strengthIndicator = document.getElementById('password-strength');
    const strongRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;
    const mediumRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{6,}$/;

    if (strongRegex.test(password)) {
      strengthIndicator.textContent = "Contraseña fuerte";
      strengthIndicator.className = "text-green-500";
    } else if (mediumRegex.test(password)) {
      strengthIndicator.textContent = "Contraseña moderada: agrega un carácter especial o más longitud.";
      strengthIndicator.className = "text-yellow-500";
    } else {
      strengthIndicator.textContent = "Contraseña débil: usa mayúsculas, números y caracteres especiales.";
      strengthIndicator.className = "text-red-500";
    }
  });

</script>
@endsection
