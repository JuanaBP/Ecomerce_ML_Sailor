@extends('layouts.cliente')

@section('title', 'Perfil')

@section('content')
@if (session('info'))
<div class="alert mx-auto max-w-3xl mt-4 bg-yellow-200 text-gray-800 dark:bg-yellow-400 dark:text-gray-900 p-4 rounded-lg shadow-lg flex items-center justify-between">
  <span>{{ session('info') }}</span>
  <button class="text-lg font-bold focus:outline-none" onclick="this.parentElement.style.display='none';">&times;</button>
</div>
@endif

<div class="min-h-screen flex items-center justify-center bg-gradient-to-b from-pink-50 to-white dark:from-gray-900 dark:to-gray-800 p-6">
  <div class="w-full max-w-5xl bg-white dark:bg-gray-800 rounded-3xl overflow-hidden shadow-2xl border border-pink-200 dark:border-pink-600 transition-all">

    <!-- Portada -->
    <div class="relative">
      <img class="w-full h-48 sm:h-64 object-cover opacity-90" src="https://png.pngtree.com/thumb_back/fw800/back_our/20190622/ourmid/pngtree-network-information-electronic-technology-background-image_209089.jpg" alt="Fondo de perfil">
      <div class="absolute inset-0 flex items-center justify-center mt-16 sm:mt-20">
        <img class="h-28 w-28 sm:h-36 sm:w-36 bg-white dark:bg-gray-700 p-1 rounded-full border-4 border-white dark:border-pink-500 shadow-lg object-cover" src="https://archive.org/download/HeaderIconUser/Header-Icon-User.png" alt="Foto de perfil">
      </div>
    </div>

    <!-- Datos -->
    <div class="pt-24 sm:pt-28 pb-12 px-8 sm:px-16 text-center">
      <h2 class="text-3xl sm:text-4xl font-extrabold text-pink-600 dark:text-pink-300 tracking-wide">{{ $cliente->name }}</h2>
      <p class="text-md sm:text-lg text-gray-600 dark:text-gray-300 italic mt-1">{{ $cliente->email }}</p>

      <!-- Info estructurada -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 mt-8 text-left">
        <div class="flex gap-4 items-start">
          <i class="fas fa-id-card text-pink-500 dark:text-pink-300 text-2xl"></i>
          <div>
            <p class="font-semibold text-gray-800 dark:text-white">Carnet de Identidad</p>
            <p class="text-gray-600 dark:text-gray-300">{{ $cliente->ci }}</p>
          </div>
        </div>
        <div class="flex gap-4 items-start">
          <i class="fas fa-map-marker-alt text-pink-500 dark:text-pink-300 text-2xl"></i>
          <div>
            <p class="font-semibold text-gray-800 dark:text-white">Dirección</p>
            <p class="text-gray-600 dark:text-gray-300">{{ $cliente->direccion }}</p>
          </div>
        </div>
        <div class="flex gap-4 items-start sm:col-span-2">
          <i class="fas fa-phone-alt text-pink-500 dark:text-pink-300 text-2xl"></i>
          <div>
            <p class="font-semibold text-gray-800 dark:text-white">Teléfono</p>
            <p class="text-gray-600 dark:text-gray-300">{{ $cliente->telefono }}</p>
          </div>
        </div>
      </div>

      <!-- Botón -->
      <div class="mt-10 flex justify-center">
        <a href="{{ route('cliente.editperfil') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-pink-400 to-pink-500 hover:from-pink-500 hover:to-pink-600 text-white px-6 py-3 rounded-full text-lg font-semibold shadow-lg transform hover:scale-105 transition duration-300">
          <i class="fas fa-edit"></i>
          Editar Perfil
        </a>
      </div>
    </div>
  </div>
</div>
@endsection

@section('css')
<link rel="stylesheet" href="/css/admin_custom.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@stop

@section('js')
<script>
  console.log('Perfil con UX/UI mejorado cargado.');

</script>
@stop

