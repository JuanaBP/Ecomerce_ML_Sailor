<div class="flex flex-col lg:flex-row min-h-screen bg-gray-50 dark:bg-gray-900">

  <!-- Contenido Principal -->
  <div class="p-6 w-full max-w-4xl mx-auto">

    <!-- Buscador -->
    <div class="relative mb-6">
      <input type="text" wire:model="search" id="buscador" name="buscador" class="w-full p-3 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 bg-gray-50 text-gray-900 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Buscar productos..." required>
      <i class="bx bx-search absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 dark:text-gray-300 text-xl"></i>
    </div>

    <!-- Título del Pedido -->
    <p class="text-center font-bold text-2xl text-gray-800 dark:text-white">Pedido #{{ $pedido->id }}</p>

    <!-- Categorías -->
    <p class="mt-6 text-center font-semibold text-xl text-gray-700 dark:text-gray-300">Categorías</p>
    <div class="mt-4 flex flex-wrap justify-center gap-4">
      @foreach ($categorias as $categoria)
      <div class="flex flex-col items-center w-20">
        <a href="{{ route('cliente.pedidos.indexCategoria', [$categoria->id,  $pedido->id] ) }}" class="flex items-center justify-center w-16 h-16 bg-red-500 hover:bg-red-600 text-white rounded-full shadow-lg transition-all duration-300">
          <i class="bx bx-category text-3xl"></i>
        </a>
        <span class="mt-2 text-gray-700 dark:text-gray-300 text-sm font-medium text-center">{{ $categoria->nombre }}</span>
      </div>
      @endforeach
    </div>

    <!-- Productos -->
    <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
      @if ($productos->count())
      @foreach ($productos as $producto)
      <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-lg overflow-hidden transform hover:scale-105 transition duration-300">
        <iframe height="200" width="100%" scrolling="no" src="{{ $producto->imagen }}" frameBorder="0" class="object-cover"></iframe>
        <div class="p-4">
          <h3 class="text-lg font-semibold text-gray-800 dark:text-white">{{ $producto->nombre }}</h3>
          <p class="text-gray-600 dark:text-gray-300 text-sm">{{ $producto->descripcion }}</p>
          @foreach ($marcas as $marca)
          @if ($marca->id == $producto->marca_id)
          <p class="text-gray-700 dark:text-gray-400 text-sm font-medium">Marca: {{ $marca->nombre }}</p>
          @endif
          @endforeach
          <p class="text-gray-700 dark:text-gray-400 text-sm font-medium">Stock: {{ $producto->stock }}</p>

          {!! Form::open(['route' => ['cliente.pedidos.storeP', $producto->id], 'autocomplete' => 'off']) !!}
          <div class="mt-4 flex flex-col space-y-2">
            <input type="text" class="text-center bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg p-2" name="idpedido" value="{{ $pedido->id }}" readonly>
            <input type="number" min="1" class="border border-gray-300 dark:border-gray-600 rounded-lg p-2 text-center" name="cantidad" placeholder="Cantidad" required>
          </div>
          <p class="text-xl font-semibold text-gray-800 dark:text-white mt-3">{{ $producto->precio }} BS</p>
          <button type="submit" class="w-full mt-4 flex items-center justify-center bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-semibold py-2 rounded-lg transition-all duration-300">
            <i class="bx bx-cart text-xl mr-2"></i> Agregar al carrito
          </button>
          {!! Form::close() !!}
        </div>
      </div>
      @endforeach

      <!-- Paginación -->
      <div class="col-span-full mt-6 flex justify-center">
        {{ $productos->onEachSide(1)->links() }}
      </div>

      @else
      <div class="mt-6 text-center text-gray-700 dark:text-gray-300 font-semibold">
        <strong>No hay productos disponibles</strong>
      </div>
      @endif
    </div>
  </div>
</div>

