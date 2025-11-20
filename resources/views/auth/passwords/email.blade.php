@extends('adminlte::auth.passwords.email')

@section('content')
<div class="flex justify-center items-center min-h-screen bg-gray-100">
  <div class="w-full max-w-lg bg-white rounded-lg shadow-lg p-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-4 text-center">
      Restablecer Contraseña
    </h1>

    @if (session('status'))
    <div class="mb-4 p-4 text-green-700 bg-green-100 rounded-lg">
      {{ __('Se ha enviado un enlace para restablecer tu contraseña a tu correo.') }}
    </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
      @csrf

      <!-- Campo de correo -->
      <div class="mb-4">
        <label for="email" class="block text-gray-700 font-medium mb-2">
          Dirección de Correo Electrónico
        </label>
        <input id="email" type="email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-400 focus:outline-none" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
        @error('email')
        <span class="text-red-500 text-sm mt-1 block">
          <strong>{{ $message }}</strong>
        </span>
        @enderror
      </div>

      <!-- Botón de envío -->
      <div class="flex justify-end">
        <button type="submit" class="px-6 py-2 bg-red-600 text-white rounded-lg shadow-md hover:bg-red-500 focus:outline-none focus:ring-2 focus:ring-red-400 transition duration-200">
          Enviar Enlace para Restablecer
        </button>
      </div>
    </form>
  </div>
</div>
@endsection

