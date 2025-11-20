@extends('layouts.cliente')

@section('title', 'Detalles de Pedido')

@section('content')
<div class="">
  <!-- Botón de regreso -->
  <a href="{{ route('admin.pedidos.index') }}" class="items-center text-white bg-red-600 hover:bg-red-700 px-4 py-2 rounded-md mb-4">
    <i class="fa fa-arrow-left mr-2"></i>
  </a>

  <h1 class="text-2xl font-bold text-gray-900 dark:text-white text-center">Mi Carrito</h1>
  <h2 class="text-md text-gray-700 dark:text-gray-300 text-center mb-4">Cantidad de vistas: {{ $cantidad }}</h2>

  <!-- Buscador -->
  <input id="buscar" type="text" placeholder="Buscar productos..." class="w-full p-2 border rounded-md mb-4">

  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    @foreach ($detalles as $detalle)
    @foreach ($productos as $producto)
    @if ($producto->id == $detalle->producto_id)
    <div class="producto-card bg-white dark:bg-gray-800 shadow-md p-4 rounded-lg flex items-center hidden">
      <img src="{{ $producto->imagen_url }}" alt="{{ $producto->nombre }}" class="w-24 h-24 object-cover rounded-md mr-4">
      <div>
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $producto->nombre }}</h3>
        <p class="text-gray-700 dark:text-gray-300">Precio: <strong>{{ $producto->precio }} Bs.</strong></p>
        <p class="text-gray-700 dark:text-gray-300">Cantidad: <strong>{{ $detalle->cantidad }}</strong></p>
        <p class="text-gray-700 dark:text-gray-300">Total: <strong>{{ $detalle->precio }} Bs.</strong></p>
      </div>
      <!-- Botón eliminar -->
      <form action="{{ route('cliente.pedidos.DetalleDestroyC', $detalle->id) }}" method="POST" class="ml-auto">
        @csrf
        @method('DELETE')
        <button type="submit" onclick="return confirm('¿Estás seguro de eliminar este producto?')" class="text-red-600 hover:bg-red-200 p-2 rounded-full">
          <i class="fa fa-trash"></i>
        </button>
      </form>
    </div>
    @endif
    @endforeach
    @endforeach
  </div>

  <!-- Botón para cargar más productos -->
  <button id="cargarMas" class="w-full bg-blue-600 text-white py-3 mt-4 rounded-md hover:bg-blue-700 hidden">Cargar más productos</button>

  <!-- Botón para realizar pedido -->
  @if ($carrito->total > 0.0)
  <a href="{{ route('cliente.pedidos.create') }}" class="block w-full text-center bg-green-600 text-white py-3 mt-4 rounded-md hover:bg-green-700">
    <i class="fa fa-cart-plus"></i> Realizar Pedido
  </a>
  @else
  <button class="w-full bg-gray-300 text-white py-3 mt-4 rounded-md" disabled>Carrito Vacío</button>
  @endif
</div>

@endsection

@section('js')
<script>
  document.addEventListener('DOMContentLoaded', function() {
    let productos = document.querySelectorAll('.producto-card');
    let mostrar = 4; // Cantidad de productos visibles inicialmente

    // Mostrar los primeros productos
    productos.forEach((producto, index) => {
      if (index < mostrar) {
        producto.style.display = 'flex';
      }
    });

    // Botón de cargar más productos
    let cargarMasBtn = document.getElementById('cargarMas');
    if (productos.length > mostrar) {
      cargarMasBtn.style.display = 'block';
    }

    cargarMasBtn.addEventListener('click', function() {
      let ocultos = Array.from(productos).filter(p => p.style.display === 'none');
      ocultos.slice(0, 4).forEach(p => p.style.display = 'flex');

      if (ocultos.length <= 4) {
        this.style.display = 'none';
      }
    });

    // Buscador de productos
    document.getElementById('buscar').addEventListener('input', function() {
      let filtro = this.value.toLowerCase();

      document.querySelectorAll('.producto-card').forEach(item => {
        let texto = item.innerText.toLowerCase();
        item.style.display = texto.includes(filtro) ? 'flex' : 'none';
      });
    });
  });

</script>
@endsection

