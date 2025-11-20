@extends('layouts.cliente')
@section('title', 'Perfil')
@section('content')
@if (session('info'))
<div class="alert mt-2 bg-green-500 text-white p-3 rounded-md">
  <span class="closebtn float-right text-xl font-bold cursor-pointer" onclick="this.parentElement.style.display='none';">&times;</span>
  {{ session('info') }}
</div>
@endif

@if (session('info2'))
<div class="alert2 mt-2 bg-red-500 text-white p-3 rounded-md">
  <span class="closebtn float-right text-xl font-bold cursor-pointer" onclick="this.parentElement.style.display='none';">&times;</span>
  {{ session('info2') }}
</div>
@endif

<div class="flex items-center justify-center min-h-screen p-4 bg-gray-100 dark:bg-gray-900">
  <div class="w-full max-w-md bg-white dark:bg-gray-800 shadow-lg rounded-lg overflow-hidden">
    <div class="h-32">
      <img class="w-full h-full object-cover" src="https://png.pngtree.com/thumb_back/fw800/back_our/20190622/ourmid/pngtree-network-information-electronic-technology-background-image_209089.jpg" alt="Background" />
    </div>
    <div class="flex justify-center -mt-12">
      <img class="h-24 w-24 bg-white p-2 rounded-full shadow-md" src="https://archive.org/download/HeaderIconUser/Header-Icon-User.png" alt="User Avatar" />
    </div>
    <div class="text-center px-6 py-4">
      {!! Form::model($cliente, ['route' => ['cliente.updatePassword'], 'method' => 'POST', 'autocomplete' => 'off']) !!}
      <h2 class="text-gray-900 dark:text-white text-2xl font-bold">{{ $cliente->name }}</h2>

      <div class="mt-4">
        <label class="block text-gray-700 dark:text-gray-300 font-bold">Nueva Contraseña</label>
        <input type="password" class="w-full border border-gray-300 rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-blue-500" name="NewPassword" required>
        @error('NewPassword')
        <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
      </div>

      <div class="mt-4">
        <label class="block text-gray-700 dark:text-gray-300 font-bold">Repita la Nueva Contraseña</label>
        <input type="password" class="w-full border border-gray-300 rounded-md p-2 focus:outline-none focus:ring-2 focus:ring-blue-500" name="New2Password" required>
        @error('New2Password')
        <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
      </div>

      <button type="submit" class="mt-6 w-full bg-yellow-400 hover:bg-yellow-500 text-white py-2 rounded-md transition duration-200">Cambiar Contraseña</button>
      {!! Form::close() !!}
    </div>
  </div>
</div>
@endsection

@section('js')
<script>
  console.log('Perfil cargado');
</script>
@livewireScripts
@stop

