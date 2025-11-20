@extends('adminlte::page')

@section('title', 'Registrar Cliente')

@section('content_header')
@extends('componentes.headadmin')
@extends('componentes.headeradmin')


@stop

<div id="contenedorPrincipal">
  @section('content')
  <div class="container ">


    <div class="row justify-content-center ">
      <!-- Título -->
      <h1 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-4">Registrar Nuevo Empleado</h1>


      <div class="col-md-12 ">
  <div class="bg-gray-200 dark:bg-gray-900 min-h-screen p-6 rounded-lg shadow-lg">


          <div class="">
            {!! Form::open(['route' => 'admin.empleados.store', 'autocomplete' => 'off']) !!}

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div class="form-group">
                {!! Form::label('name', 'Nombre', ['class' => 'text-gray-800 dark:text-white']) !!}
                {!! Form::text('name', null, ['class' => 'form-control dark:bg-gray-700 dark:text-white', 'placeholder' => 'Ingrese el Nombre del Empleado']) !!}
                @error('name')
                <strong class="text-red-500">{{ $message }}</strong>
                @enderror
              </div>
              <div class="form-group">
                {!! Form::label('telefono', 'Teléfono', ['class' => 'text-gray-800 dark:text-white']) !!}
                {!! Form::text('telefono', null, ['class' => 'form-control dark:bg-gray-700 dark:text-white', 'placeholder' => 'Ingrese el teléfono del Empleado']) !!}
                @error('telefono')
                <strong class="text-red-500">{{ $message }}</strong>
                @enderror
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
              <div class="form-group">
                {!! Form::label('direccion', 'Dirección', ['class' => 'text-gray-800 dark:text-white']) !!}
                {!! Form::text('direccion', null, ['class' => 'form-control dark:bg-gray-700 dark:text-white', 'placeholder' => 'Ingrese la dirección del Empleado']) !!}
                @error('direccion')
                <strong class="text-red-500">{{ $message }}</strong>
                @enderror
              </div>
              <div class="form-group">
                {!! Form::label('ci', 'Cédula de Identidad', ['class' => 'text-gray-800 dark:text-white']) !!}
                {!! Form::text('ci', null, ['class' => 'form-control dark:bg-gray-700 dark:text-white', 'placeholder' => 'Ingrese el carnet del Empleado']) !!}
                @error('ci')
                <strong class="text-red-500">{{ $message }}</strong>
                @enderror
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
              <div class="form-group">
                {!! Form::label('cargo', 'Cargo', ['class' => 'text-gray-800 dark:text-white']) !!}
                {!! Form::text('cargo', null, ['class' => 'form-control dark:bg-gray-700 dark:text-white', 'placeholder' => 'Ingrese el cargo del Empleado']) !!}
                @error('cargo')
                <strong class="text-red-500">{{ $message }}</strong>
                @enderror
              </div>
              <div class="form-group">
                {!! Form::label('sueldo', 'Sueldo', ['class' => 'text-gray-800 dark:text-white']) !!}
                {!! Form::text('sueldo', null, ['class' => 'form-control dark:bg-gray-700 dark:text-white', 'placeholder' => 'Ingrese el sueldo del Empleado']) !!}
                @error('sueldo')
                <strong class="text-red-500">{{ $message }}</strong>
                @enderror
              </div>
              <div class="form-group">
                {!! Form::label('email', 'E-mail', ['class' => 'text-gray-800 dark:text-white']) !!}
                {!! Form::text('email', null, ['class' => 'form-control dark:bg-gray-700 dark:text-white', 'placeholder' => 'Ingrese el E-mail del Usuario']) !!}
                @error('email')
                <strong class="text-red-500">{{ $message }}</strong>
                @enderror
              </div>
            </div>

            <div class="mt-4">
              <label for="password" class="text-gray-800 dark:text-white">Contraseña:</label>
              <input type="password" class="form-control dark:bg-gray-700 dark:text-white" name="password" placeholder="Ingrese su nueva contraseña" required>
              @error('password')
              <strong class="text-red-500">{{ $message }}</strong>
              @enderror
            </div>

            <div class="flex justify-between mt-6">
              <button class="px-6 py-2 bg-blue-600 dark:bg-blue-500 text-white rounded-md shadow-md 
                                   hover:bg-blue-500 dark:hover:bg-blue-400 transition-all" type="submit">

                <i class="fa fa-save"> Registrar Cliente</i>
              </button>
              <a class="px-6 py-2 bg-red-600 dark:bg-red-500 text-white rounded-md shadow-md 
                               hover:bg-red-500 dark:hover:bg-red-400 transition-all" href="{{ route('admin.empleados.index') }}">

                <i class="fa fa-arrow-left"> Atrás</i>
              </a>
            </div>

            {!! Form::close() !!}
          </div>
        </div>
      </div>
    </div>
  </div>
  @stop

  @section('css')
  @livewireStyles
  @stop

  @section('js')
  @livewireScripts
  @stop

