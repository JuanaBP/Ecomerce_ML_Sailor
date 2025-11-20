@extends('adminlte::page')
@section('title', 'Crear Usuario')
@section('content_header')
@extends('componentes.headadmin')
@extends('componentes.headeradmin')
@stop
<div id="contenedorPrincipal">
  @section('content')

    {{-- Mensaje de éxito --}}
    @if(session('info'))
    <div class="bg-green-500 text-white text-sm p-3 rounded-md shadow-md text-center mb-4 animate-fade-in">
      <strong>{{ session('info') }}</strong>
    </div>
    @endif

  <div class="max-w-4xl mx-auto mt-6 p-6 rounded-lg shadow-lg transition-all bg-gray-50 dark:bg-gray-900">
    <h1 class="text-3xl font-extrabold tracking-wide text-gray-900 dark:text-white mb-6 text-center transition-all"> Crear Nuevo Usuario</h1>

      {!! Form::open(['route' => 'admin.users.store', 'autocomplete' => 'off']) !!}

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Nombre -->
        <div class="mb-4">
          <label for="name" class="block text-gray-800 dark:text-gray-300 font-semibold mb-1">Nombre</label>
          <input type="text" id="name" name="name" class="w-full px-4 py-2 border rounded-md bg-gray-100 dark:bg-gray-700 
               dark:text-white focus:ring-2 focus:ring-blue-500 transition-all outline-none" placeholder="Ingrese el Nombre del Usuario">
          @error('name')
          <span class="text-red-500 text-sm">{{ $message }}</span>
          @enderror
        </div>

        <!-- Email -->
        <div class="mb-4">
          <label for="email" class="block text-gray-800 dark:text-gray-300 font-semibold mb-1">E-mail</label>
          <input type="email" id="email" name="email" class="w-full px-4 py-2 border rounded-md bg-gray-100 dark:bg-gray-700 
               dark:text-white focus:ring-2 focus:ring-blue-500 transition-all outline-none" placeholder="Ingrese el E-mail del Usuario">
          @error('email')
          <span class="text-red-500 text-sm">{{ $message }}</span>
          @enderror
        </div>



        <!-- Contraseña -->
        <div>
          <label for="password" class="block text-gray-800 dark:text-gray-300 font-semibold">Contraseña:</label>
          <input type="password" name="password" class="w-full px-4 py-2 border rounded-md bg-gray-100 dark:bg-gray-700
            dark:text-white focus:ring-2 focus:ring-blue-500 transition-all outline-none" placeholder="Ingrese su nueva contraseña">

          @error('password')
          <span class="text-red-500 text-sm">{{ $message }}</span>
          @enderror
        </div>

        <!-- Roles -->
        <div>
          <label class="block text-gray-800 dark:text-gray-300 font-semibold mb-2">Roles:</label>
          <div class="space-y-3">
            @foreach($roles as $role)
            <div class="flex items-center space-x-3">
              <input type="checkbox" name="roles[]" value="{{ $role->id }}" class="w-5 h-5 rounded-md border-gray-400 dark:border-gray-600 
                                                  bg-gray-100 dark:bg-gray-700 focus:ring-blue-500">
              <span class="text-gray-900 dark:text-gray-300">{{ $role->name }}</span>
            </div>
            @endforeach
          </div>
        </div>
      </div>

      <!-- Botones -->
      <div class="flex justify-between mt-8">
        <button class="px-6 py-2 bg-blue-600 dark:bg-blue-500 text-white rounded-md shadow-md 
                                   hover:bg-blue-500 dark:hover:bg-blue-400 transition-all">
          <i class="fa fa-save"></i> Crear Usuario
        </button>

        <a href="{{ route('admin.users.index') }}" class="px-6 py-2 bg-red-600 dark:bg-red-500 text-white rounded-md shadow-md 
                               hover:bg-red-500 dark:hover:bg-red-400 transition-all">
          <i class="fa fa-arrow-left"></i> Atrás
        </a>
      </div>

      {!! Form::close() !!}

  </div>
</div>


@stop

@section('css')
@livewireStyles
@stop

@section('js')
@livewireScripts
@stop
