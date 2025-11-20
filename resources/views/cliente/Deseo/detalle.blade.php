@extends('layouts.cliente')
@section('title', 'Detalles de Deseo')
@section('content')

@if (session('info'))
<div class="bg-pink-100 dark:bg-pink-950 text-white p-3 rounded-lg mb-4 text-center">
  <strong>{{ session('info') }}</strong>
</div>
@endif
<!-- Botón de regreso (más visual, suave y moderno) -->
<a href="{{ route('admin.pedidos.index') }}" class="inline-flex items-center gap-2 bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded-full shadow-md transition duration-300 mb-4 ml-2">
  <i class="fa fa-arrow-left"></i>
  <span>Volver</span>
</a>

<!-- Título principal -->
<h1 class="text-3xl font-extrabold text-center text-pink-600 dark:text-pink-400 mb-2 tracking-wide">MI LISTA DE DESEOS</h1>

<!-- Subtítulo de vistas -->
<h2 class="text-sm text-center text-gray-600 dark:text-gray-300 mb-4 italic">Vistas: <span class="font-semibold">{{ $cantidad }}</span></h2>

<!-- Botón para agregar todo al carrito -->
<div class="text-center mb-6">
  {!! Form::open(['route' => 'cliente.pedidos.createC', 'autocomplete' => 'off']) !!}
  <input type="hidden" name="direccion_ip" value="{{ request()->ip() }}" required>

  <button class="inline-flex items-center gap-2 bg-indigo-500 hover:bg-indigo-600 text-white py-2 px-5 rounded-full shadow-lg transition transform hover:scale-105 duration-300">
    <i class="fa fa-cart-plus"></i>
    <span>Agregar todo al carrito</span>
  </button>
  {!! Form::close() !!}
</div>


<!-- Barra de búsqueda -->
<div class="sticky top-0 z-10 p-3 flex items-center gap-2">
  <i class="fa fa-search text-gray-500"></i>
  <input type="text" id="buscar" placeholder="Buscar en mi lista de deseos..." class="w-full px-3 py-2 rounded-lg border focus:ring-2 focus:ring-indigo-500 dark:bg-gray-800 dark:text-white">
</div>
<!-- Contenedor principal -->
<div class="p-3">
  <!-- 🖥 Vista de tabla para escritorio -->
  <div class="hidden md:block">
    <table class="w-full border-collapse overflow-hidden shadow-lg rounded-xl text-sm">
      <thead class="bg-pink-500 text-white uppercase tracking-wider text-xs">
        <tr>
          <th class="p-3 text-left">Producto</th>
          <th class="p-3 text-left">Precio</th>
          <th class="p-3 text-left">Cantidad</th>
          <th class="p-3 text-center">Acciones</th>
        </tr>
      </thead>
      <tbody id="tabla-deseos" class="divide-y divide-pink-100 dark:divide-gray-700 bg-white dark:bg-gray-900">
        @foreach ($detalles as $detalle)
        @foreach ($productos as $producto)
        @if ($producto->id == $detalle->producto_id)
        <tr class="hover:bg-pink-50 dark:hover:bg-gray-800 transition duration-200">
          <td class="p-3 flex items-center gap-3">
            <img src="{{ asset('storage/productos/'.$producto->imagen) }}" alt="{{ $producto->nombre }}" class="w-12 h-12 rounded-lg object-cover shadow-sm">
            <span class="text-gray-900 dark:text-white font-medium">{{ $producto->nombre }}</span>
          </td>
          <td class="p-3 text-pink-700 dark:text-pink-300 font-semibold">{{ $producto->precio }} BS</td>
          <td class="p-3 text-gray-600 dark:text-gray-300">{{ $detalle->cantidad }}</td>
          <td class="p-3 flex justify-center gap-2">
            <!-- Añadir al carrito con toast -->
            <form action="{{ route('cliente.pedidos.createCID', $detalle->id) }}" method="POST" x-data="{ showToast: false }" @submit.prevent="showToast = true; setTimeout(() => showToast = false, 3000); $el.submit()">
              @csrf
              <button class="bg-yellow-400 hover:bg-yellow-500 text-white p-2 rounded-full transition transform hover:scale-110 shadow-sm">
                <i class="fa fa-cart-plus"></i>
              </button>
              <div x-show="showToast" x-transition.opacity.out.duration.500ms class="fixed top-5 right-5 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg text-sm font-semibold">
                Producto agregado correctamente
              </div>
            </form>

            <!-- Eliminar -->
            <form action="{{ route('cliente.pedidos.DetalleDestroyC', $detalle->id) }}" method="POST" onsubmit="return confirm('¿Eliminar este producto?')">
              @csrf
              @method('DELETE')
              <button class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-full shadow-sm">
                <i class="fa fa-trash"></i>
              </button>
            </form>
          </td>
        </tr>
        @endif
        @endforeach
        @endforeach
      </tbody>
    </table>
  </div>

  <!-- 📱 Vista mobile como tarjetas -->
  <div id="lista-deseos" class="md:hidden space-y-4 mt-4">
    @foreach ($detalles as $detalle)
    @foreach ($productos as $producto)
    @if ($producto->id == $detalle->producto_id)
    <div class="bg-white dark:bg-gray-900 p-4 rounded-xl shadow-md flex items-center transition hover:scale-105">
      <img src="{{ asset('storage/productos/'.$producto->imagen) }}" alt="{{ $producto->nombre }}" class="w-16 h-16 rounded-xl object-cover shadow-sm">
      <div class="flex-1 ml-4">
        <h3 class="text-lg font-bold text-pink-700 dark:text-pink-300">{{ $producto->nombre }}</h3>
        <p class="text-sm text-gray-600 dark:text-gray-400">Precio: <span class="font-semibold">{{ $producto->precio }} BS</span></p>
        <p class="text-xs text-gray-500 dark:text-gray-400">Cantidad: {{ $detalle->cantidad }}</p>
      </div>
      <div class="flex space-x-2">
        <form action="{{ route('cliente.pedidos.createCID', $detalle->id) }}" method="POST">
          @csrf
          <button class="bg-yellow-400 hover:bg-yellow-500 text-white p-2 rounded-full shadow-sm">
            <i class="fa fa-cart-plus"></i>
          </button>
        </form>
        <form action="{{ route('cliente.pedidos.DetalleDestroyC', $detalle->id) }}" method="POST" onsubmit="return confirm('¿Eliminar este producto?')">
          @csrf
          @method('DELETE')
          <button class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-full shadow-sm">
            <i class="fa fa-trash"></i>
          </button>
        </form>
      </div>
    </div>
    @endif
    @endforeach
    @endforeach
  </div>

  <!-- 📲 Botón "Cargar más" -->
  <div class="md:hidden text-center mt-6">
    <button id="cargarMas" class="bg-pink-600 hover:bg-pink-700 text-white py-2 px-5 rounded-lg shadow-md text-sm transition">
      <i class="fa fa-chevron-down mr-1"></i> Cargar más
    </button>
  </div>
</div>


@stop
@section('js')
<script>
  document.addEventListener('DOMContentLoaded', function() {
    let productos = document.querySelectorAll('.producto-card');
    let mostrar = 5; // Número de productos visibles inicialmente
    productos.forEach((producto, index) => {
      if (index >= mostrar) {
        producto.style.display = 'none';
      }
    });
    document.getElementById('cargarMas').addEventListener('click', function() {
      let ocultos = Array.from(productos).filter(p => p.style.display === 'none');
      ocultos.slice(0, 5).forEach(p => p.style.display = 'flex');
      if (ocultos.length <= 5) {
        this.style.display = 'none';
      }
    });
    // Filtro de búsqueda
    document.getElementById('buscar').addEventListener('input', function() {
      let filtro = this.value.toLowerCase();
      document.querySelectorAll('#tabla-deseos tr, .producto-card').forEach(item => {
        item.style.display = item.innerText.toLowerCase().includes(filtro) ? '' : 'none';
      });
    });
  });

</script>
@stop
