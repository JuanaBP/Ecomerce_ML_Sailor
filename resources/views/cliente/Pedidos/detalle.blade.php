@extends('layouts.cliente')

@section('title', 'Detalles de Pedido')

@section('content')
@if (session('info'))
<div class="bg-green-100 text-green-800 p-4 mb-4 rounded-lg shadow-md">
  <strong>{{ session('info') }}</strong>
</div>
@endif

<h1 class="text-center text-2xl font-semibold mb-6">DETALLES DE MIS PEDIDOS</h1>


<a class="btn btn-danger float-left" href="{{ route('admin.pedidos.index') }}">
  <i class="fa fa-arrow-left"></i>
</a>
<h1 class="text-right text-xl font-bold">
  <strong>Pedido:</strong> {{ $pedido->id }}
  <span class="mx-4">|</span> <strong>Cliente:</strong> {{ $cliente->name }}
</h1>

<!-- Buscador -->
<div class="mb-4">
  <input type="text" id="search" placeholder="Buscar producto..." class="w-full p-3 border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:text-white">
</div>


<div id="pedido-list" class="space-y-4">
  @foreach ($detalles as $detalle)
  <div class="p-4 bg-white dark:bg-gray-900 rounded-lg shadow-md flex items-center justify-between">
    <div class="flex items-center space-x-4">
      @foreach ($productos as $producto)
      @if ($producto->id == $detalle->producto_id)
      <img src="{{ $producto->imagen_url }}" alt="{{ $producto->nombre }}" class="w-16 h-16 rounded-lg object-cover">
      <div>
        <p class="text-lg font-semibold">{{ $producto->nombre }}</p>
        <p class="text-sm text-gray-600 dark:text-gray-300">Precio: {{ $producto->precio }}</p>
        <p class="text-sm text-gray-600 dark:text-gray-300">Cantidad: {{ $detalle->cantidad }}</p>
        <p class="text-sm text-gray-600 dark:text-gray-300">Total: {{ $detalle->precio }}</p>
      </div>
      @endif
      @endforeach
    </div>
    @if ($pedido->estado_pago == 'Impagado')
          <form action="{{ route('cliente.pedidos.DetalleDestroy', $detalle->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este detalle {{ $detalle->id }}?')">
            @csrf
            @method('DELETE')
            <button class="bg-red-500 text-white py-2 px-4 rounded-lg hover:bg-red-600 transition duration-300" type="submit">
              <i class="fa fa-trash"></i> Eliminar
            </button>
          </form>

    @endif
  </div>
  @endforeach
</div>


<!-- Paginación -->
<div class="mt-6 flex justify-center space-x-2">
  <button id="prev" class="px-4 py-2 bg-gray-300 dark:bg-gray-700 rounded-lg">Anterior</button>
  <button id="next" class="px-4 py-2 bg-gray-300 dark:bg-gray-700 rounded-lg">Siguiente</button>
</div>

@stop



@section('js')
<script>
  document.addEventListener("DOMContentLoaded", function() {
    const searchInput = document.getElementById("search");
    const pedidoList = document.getElementById("pedido-list").children;

    searchInput.addEventListener("input", function() {
      const query = searchInput.value.toLowerCase();
      Array.from(pedidoList).forEach(card => {
        card.style.display = card.innerText.toLowerCase().includes(query) ? "flex" : "none";
      });
    });

    let currentPage = 0;
    const itemsPerPage = 5;
    const totalItems = pedidoList.length;

    function showPage(page) {
      Array.from(pedidoList).forEach((item, index) => {
        item.style.display = (index >= page * itemsPerPage && index < (page + 1) * itemsPerPage) ? "flex" : "none";
      });
    }

    document.getElementById("prev").addEventListener("click", function() {
      if (currentPage > 0) {
        currentPage--;
        showPage(currentPage);
      }
    });

    document.getElementById("next").addEventListener("click", function() {
      if ((currentPage + 1) * itemsPerPage < totalItems) {
        currentPage++;
        showPage(currentPage);
      }
    });

    showPage(0);
  });

  function confirmDelete(url) {
    if (confirm("¿Estás seguro de eliminar este producto?")) {
      window.location.href = url;
    }
  }

</script>
@stop

