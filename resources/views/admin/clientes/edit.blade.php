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
  <h1 class="text-3xl font-extrabold tracking-wide text-gray-900 dark:text-white mb-6 text-center transition-all">Editar Cliente</h1>

  <div class="">
    <div class="">
      <div class="">
        <div class="">

          {!! Form::model($cliente,['route' => ['admin.clientes.update', $cliente->id], 'method' => 'put', 'autocomplete' => 'off']) !!}

          <div class="row">
            <div class="form-group col-md-6">
              {!! Form::label('name', 'Nombre') !!}
              {!! Form::text('name', null, ['class' => 'form-control', 'placeholder' => 'Ingrese el Nombre del Cliente']) !!}

              @error('name')
              <strong class="text-danger">{{ $message }}</strong>
              @enderror


            </div>

            <div class="form-group col-md-6">
              {!! Form::label('direccion', 'Direccion') !!}
              {!! Form::text('direccion', null, ['class' => 'form-control', 'placeholder' => 'Ingrese La direccion del Cliente']) !!}

              @error('direccion')
              <strong class="text-danger">{{ $message }}</strong>
              @enderror


            </div>

          </div>

          <div class="row">
            <div class="form-group col-md-6">
              {!! Form::label('ci', 'Celuda de Identidad') !!}
              {!! Form::text('ci', null, ['class' => 'form-control', 'placeholder' => 'Ingrese el carnet del Cliente']) !!}

              @error('ci')
              <strong class="text-danger">{{ $message }}</strong>
              @enderror


            </div>

            <div class="form-group col-md-6">
              {!! Form::label('telefono', 'Telefono') !!}
              {!! Form::text('telefono', null, ['class' => 'form-control', 'placeholder' => 'Ingrese el telefono del Cliente']) !!}

              @error('telefono')
              <strong class="text-danger">{{ $message }}</strong>
              @enderror


            </div>

          </div>

          <div class="row">


            <div class="from-group col-md-6">
              {!! Form::label('email', 'E-mail') !!}
              {!! Form::text('email', null, ['class' => 'form-control', 'placeholder' => 'Ingrese el E-mail del Usuario']) !!}

              @error('email')
              <strong class="text-danger">{{ $message }}</strong>
              @enderror

            </div>

            <div class="from-group col-md-6">
              <label for="password" class="">Contraseña:</label>
              <input type="password" class="form-control" name="password" placeholder="Ingrese su nueva contraseña" autofocus>

              @error('password')
              <strong class="text-danger">{{ $message }}</strong>
              @enderror

            </div>
          </div>



          <br>


  

              <!-- Botones -->
              <div class="flex justify-between mt-6">
                <!-- Guardar -->
                <button type="submit" rel="tooltip" class="px-6 py-2 bg-blue-600 dark:bg-blue-500 text-white rounded-md shadow-md 

                                   hover:bg-blue-500 dark:hover:bg-blue-400 transition-all">
                  <i class="fa fa-save"></i> Guardar
                </button>
                <!-- Atrás -->
                <a href="{{ route('admin.clientes.index') }}" class="px-6 py-2 bg-red-600 dark:bg-red-500 text-white rounded-md shadow-md 

                               hover:bg-red-500 dark:hover:bg-red-400 transition-all">
                  <i class="fa fa-arrow-left"></i> Atrás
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
<link rel="stylesheet" href="/css/admin_custom.css">
@livewireStyles
@stop

@section('js')
<script>
  console.log('hi!')

</script>
@livewireScripts
@stop

