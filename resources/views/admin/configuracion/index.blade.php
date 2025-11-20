@extends('adminlte::page')
@section('title', 'Gestionar Configuraciones')
@section('content_header')
@include('componentes.headadmin')
@include('componentes.headeradmin')
@stop

<div id="contenedorPrincipal">
  @section('content')
  @if (session('info'))
  <div class="alert alert-success">
    <strong> {{ session('info') }}</strong>
  </div>
  @endif

  <div class="max-w-4xl mx-auto mt-6 p-6 rounded-lg shadow-lg transition-all bg-gray-50 dark:bg-gray-900">
    {{-- Título con mejor estilo --}}
    <h1 class="text-3xl font-extrabold tracking-wide text-gray-900 dark:text-white mb-6 text-center transition-all">
      Configuraciones de la SAILOR MOON SCZ
    </h1>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
      <div class="space-y-1">
        <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">ID:</label>
        <p class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300 p-2 rounded-md text-sm">{{$configuracion->id}}</p>
      </div>
      <div class="space-y-1">
        <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">Razón Social:</label>
        <p class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300 p-2 rounded-md text-sm">{{$configuracion->razon_social}}</p>
      </div>
      <div class="space-y-1">
        <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">Nro de Factura:</label>
        <p class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300 p-2 rounded-md text-sm">{{$configuracion->factura}}</p>
      </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
      <div class="space-y-1">
        <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">E-mail:</label>
        <p class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300 p-2 rounded-md text-sm">{{$configuracion->email}}</p>
      </div>
      <div class="space-y-1">
        <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">Teléfono:</label>
        <p class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300 p-2 rounded-md text-sm">{{$configuracion->telefono}}</p>
      </div>
      <div class="space-y-1">
        <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">Dirección:</label>
        <p class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300 p-2 rounded-md text-sm">{{$configuracion->direccion}}</p>
      </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
      <div class="space-y-1">
        <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">Responsable:</label>
        <p class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300 p-2 rounded-md text-sm">{{$configuracion->responsable}}</p>
      </div>
    </div>
    <div class="flex justify-between mt-6">
      <button onclick="history.back()" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-2 px-4 rounded-md flex items-center">
        <i class="fa fa-arrow-left mr-2"></i> Atrás
      </button>
      <a href="{{route('admin.configuracion.edit', 1)}}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 px-4 rounded-md flex items-center">
        <i class="fa fa-pen mr-2"></i> Editar
      </a>
    </div>
  </div>
  @stop
