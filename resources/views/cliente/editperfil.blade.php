@extends('layouts.cliente')

@section('title', 'Perfil')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-200 dark:bg-gray-800 p-4">
  <div class="container max-w-4xl bg-white dark:bg-gray-800 shadow-lg rounded-lg p-6">
    <div class="h-32 overflow-hidden rounded-t-lg">
      <img class="w-full h-full object-cover" src="https://png.pngtree.com/thumb_back/fw800/back_our/20190622/ourmid/pngtree-network-information-electronic-technology-background-image_209089.jpg" alt="Profile Background" />
    </div>
    <div class="flex justify-center -mt-12">
      <img class="h-24 w-24 bg-white dark:bg-gray-700 p-2 rounded-full border-4 border-white dark:border-gray-600" src="https://archive.org/download/HeaderIconUser/Header-Icon-User.png" alt="User Profile" />
    </div>
    <div class="px-6 py-4">
      {!! Form::model($cliente, ['route' => ['cliente.datos.update', $cliente->id], 'method' => 'put', 'autocomplete' => 'off']) !!}
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach ([
        'name' => 'Nombre',
        'email' => 'Email',
        'ci' => 'Carnet',
        'direccion' => 'Dirección',
        'telefono' => 'Teléfono'
        ] as $field => $label)
        <div>
          <p class="font-bold text-lg text-gray-800 dark:text-white">{{ $label }}</p>
          <input type="text" class="w-full border border-gray-300 dark:border-gray-600 rounded-md p-2 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-white hover:bg-gray-200 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-yellow-400" name="{{ $field }}" placeholder="{{ $cliente->$field }}" value="{{ $cliente->$field }}" required>
          @error($field)
          <strong class="text-red-500">{{ $message }}</strong>
          @enderror
        </div>
        @endforeach
      </div>
      <div class="mt-6 flex justify-center">
        <button class="w-full md:w-auto bg-yellow-400 hover:bg-yellow-500 text-white py-2 px-6 rounded-md text-lg transition duration-200 ease-in-out transform hover:scale-105" type="submit">
          Editar Perfil
        </button>
      </div>
      {!! Form::close() !!}
    </div>
  </div>
</div>
@endsection

@section('css')
<link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
<script>
  console.log('Perfil cargado');

</script>
@stop

