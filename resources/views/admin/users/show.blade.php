@extends('adminlte::page')
@section('title', 'Ver Usuario')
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
    <h1 class="text-3xl font-extrabold tracking-wide text-gray-900 dark:text-white mb-6 text-center transition-all">Ver Usuario</h1>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div class="space-y-1">
        <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">ID:</label>
        <p class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300 p-2 rounded-md text-sm">{{$user->id}}</p>
      </div>
      <div class="space-y-1">
        <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">Nombre: </label>
        <p class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300 p-2 rounded-md text-sm">{{$user->name}}</p>
      </div>
      <div class="space-y-1">
        <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">E-mail: </label>
        <p class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300 p-2 rounded-md text-sm">{{$user->email}}</p>
      </div>
      {!! Form::model($user,['route' => ['admin.users.update', $user], 'method' => 'put']) !!}
      <label for="" class="text-sm font-semibold text-gray-700 dark:text-gray-300">Rol: </label>
      @foreach($roles as $role)
      <div>
        <label for="">
          {!!Form::checkbox('roles[]', $role->id, null,['class'=> 'mr-1'])!!}
          {{$role->name}}
        </label>

      </div>
      @endforeach
      {!! Form::close() !!}
    </div>

    <div class="form-group col-md-4">
      <button onclick="history.back()" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-2 px-4 rounded-md flex items-center">
        <i class="fa fa-arrow-left mr-2"></i> Atrás
      </button>
    </div>
  </div>
  @stop

  @section('css')
  @livewireStyles
  @stop

  @section('js')

  @livewireScripts
  @stop
