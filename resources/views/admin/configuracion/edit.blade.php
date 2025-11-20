@extends('adminlte::page')
@section('title', 'Editar Configuraciones')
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
  <h1 class="text-3xl font-extrabold tracking-wide text-gray-900 dark:text-white mb-6 text-center transition-all">Editar Configuración</h1>
    {!! Form::model($configuracion, ['route' => ['admin.configuracion.update', $configuracion->id], 'method' => 'put', 'autocomplete' => 'off']) !!}
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

      {{-- ID (solo lectura) --}}
      <div class="mb-4">

        <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">ID:</label>
        <input type="text" name="id" value="{{ $configuracion->id }}" class="w-full px-4 py-2 rounded-md bg-gray-100 dark:bg-gray-700 
               dark:text-white border focus:ring-2 focus:ring-blue-500 transition-all outline-none" readonly>

      </div>
      {{-- Razón Social --}}
      <div class="mb-4">

        <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">Razón Social:</label>
        <input type="text" name="razon_social" value="{{ $configuracion->razon_social }}" class="w-full px-4 py-2 rounded-md bg-gray-100 dark:bg-gray-700 dark:text-white border focus:ring-2 focus:ring-blue-500 transition-all outline-none" required>
      </div>
      {{-- Factura --}}
      <div class="mb-4">

        <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">Número de Factura:</label>
        <input type="text" name="factura" value="{{ $configuracion->factura }}" class="w-full px-4 py-2 rounded-md bg-gray-100 dark:bg-gray-700 dark:text-white border focus:ring-2 focus:ring-blue-500 transition-all outline-none" required>
      </div>

      {{-- Email --}}
      <div class="mb-4">

        <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">E-Mail:</label>
        <input type="email" name="email" value="{{ $configuracion->email }}" class="w-full px-4 py-2 rounded-md bg-gray-100 dark:bg-gray-700 dark:text-white border focus:ring-2 focus:ring-blue-500 transition-all outline-none" required>
      </div>

      {{-- Teléfono --}}
    <div class="mb-4">

        <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">Teléfono:</label>
        <input type="text" name="telefono" value="{{ $configuracion->telefono }}" class="w-full px-4 py-2 rounded-md bg-gray-100 dark:bg-gray-700 dark:text-white border focus:ring-2 focus:ring-blue-500 transition-all outline-none" pattern="\+[1-9]\d*" title="Prefijo de país seguido de un número" required>
      </div>

      {{-- Dirección --}}
      <div class="mb-4">

        <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">Dirección:</label>
        <input type="text" name="direccion" value="{{ $configuracion->direccion }}" class="w-full px-4 py-2 rounded-md bg-gray-100 dark:bg-gray-700 dark:text-white border focus:ring-2 focus:ring-blue-500 transition-all outline-none" required>
      </div>

      {{-- Responsable --}}
    <div class="mb-4">

        <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">Responsable:</label>
        <input type="text" name="responsable" value="{{ $configuracion->responsable }}" class="w-full px-4 py-2 rounded-md bg-gray-100 dark:bg-gray-700 dark:text-white border focus:ring-2 focus:ring-blue-500 transition-all outline-none">
      </div>

    </div>

    {{-- Botones de acción --}}
    <div class="flex flex-wrap justify-between mt-6">
      <button onclick="history.back()" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-2 px-4 rounded-md flex items-center transition-all">
        <i class="fa fa-arrow-left mr-2"></i> Atrás
      </button>
      {!! Form::submit('Guardar', ['class' => 'bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded-md transition-all']) !!}
    </div>

    {!! Form::close() !!}
  </div>
</div>

  @stop


