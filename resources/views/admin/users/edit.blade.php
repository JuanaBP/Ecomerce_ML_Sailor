@extends('adminlte::page')
@section('title', 'Editar Usuario')
@section('content_header')
@include('componentes.headadmin')
@include('componentes.headeradmin')
@stop
<div id="contenedorPrincipal">
  @section('content')

  {{-- Mensaje de éxito --}}
  @if(session('info'))
  <div class="bg-green-500 text-white text-sm p-3 rounded-md shadow-md text-center mb-4 animate-fade-in">
    <strong>{{ session('info') }}</strong>
  </div>
  @endif

  {{-- Tarjeta de formulario --}}
  <div class="max-w-4xl mx-auto mt-6 p-6 rounded-lg shadow-lg transition-all bg-gray-50 dark:bg-gray-900">
    <h1 class="text-3xl font-extrabold tracking-wide text-gray-900 dark:text-white mb-6 text-center transition-all">Editar Usuario</h1>
    {!! Form::model($user, ['route' => ['admin.users.update', $user], 'method' => 'put', 'autocomplete' => 'off']) !!}
    <!-- Contenedor en Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <!-- ID -->
      <div class="mb-4">
        <label for="id" class="block font-semibold text-gray-700 dark:text-gray-300">ID:</label>
        <input type="text" class="w-full px-4 py-2 rounded-md bg-gray-100 dark:bg-gray-700 
               dark:text-white border focus:ring-2 focus:ring-blue-500 transition-all outline-none" name="id" value="{{ $user->id }}" readonly>
      </div>
      <!-- Nombre -->
      <div class="mb-4">
        <label for="name" class="block font-semibold text-gray-700 dark:text-gray-300">Nombre:</label>
        <input type="text" class="w-full px-4 py-2 rounded-md bg-gray-100 dark:bg-gray-700 
               dark:text-white border focus:ring-2 focus:ring-blue-500 transition-all outline-none" name="name" value="{{ $user->name }}" required>
      </div>
      <!-- Email -->
      <div class="mb-4">
        <label for="email" class="block font-semibold text-gray-700 dark:text-gray-300">E-Mail:</label>
        <input type="email" class="w-full px-4 py-2 rounded-md bg-gray-100 dark:bg-gray-700 
               dark:text-white border focus:ring-2 focus:ring-blue-500 transition-all outline-none" name="email" value="{{ $user->email }}" required>
      </div>
      <!-- Contraseña -->
      <div class="mb-4">
        <label for="password" class="block font-semibold text-gray-700 dark:text-gray-300">Contraseña:</label>
        <input type="password" class="w-full px-4 py-2 rounded-md bg-gray-100 dark:bg-gray-700 
               dark:text-white border focus:ring-2 focus:ring-blue-500 transition-all outline-none" name="password" placeholder="Ingrese su nueva contraseña" required>
      </div>
    </div> <!-- Fin del grid -->
    <!-- Roles -->
    <div class="mb-4">
      <label class="block font-semibold text-gray-700 dark:text-gray-300">Roles:</label>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
        @foreach($roles as $role)
        <div class="flex items-center">
          {!! Form::checkbox('roles[]', $role->id, null, ['class' => 'mr-2']) !!}
          <span class="text-gray-700 dark:text-gray-300">{{ $role->name }}</span>
        </div>
        @endforeach
      </div>
    </div>
    <!-- Botones -->
    <div class="flex justify-between mt-6">
      <!-- Guardar -->
      <button class="px-6 py-2 bg-blue-600 dark:bg-blue-500 text-white rounded-md shadow-md 
                                   hover:bg-blue-500 dark:hover:bg-blue-400 transition-all">
        <i class="fa fa-save"></i> Guardar
      </button>
      <!-- Atrás -->
      <a href="{{ route('admin.users.index') }}" class="px-6 py-2 bg-red-600 dark:bg-red-500 text-white rounded-md shadow-md 
                               hover:bg-red-500 dark:hover:bg-red-400 transition-all">
        <i class="fa fa-arrow-left"></i> Atrás
      </a>
    </div>
    {!! Form::close() !!}
  </div>

  @stop

  @section('css')
  @livewireStyles
  @stop

  @section('js')
  @livewireScripts
  @stop
