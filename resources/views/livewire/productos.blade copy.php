<div class="flex flex-col lg:flex-row min-h-screen bg-gray-50 dark:bg-gray-900">
  <!-- Contenido Principal -->
  <div class="p-6 w-full max-w-5xl mx-auto">
    <!-- Buscador -->
    <div class="relative mb-6 w-full max-w-md mx-auto">
      <input type="text" wire:model="search" id="buscador" name="buscador" class="w-full p-3 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 bg-gray-50 text-gray-900 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Buscar productos..." required>
      <i class="bx bx-search absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 dark:text-gray-300 text-xl"></i>
    </div>

    <!-- Categorías -->
    <p class="mt-6 text-center font-semibold text-xl text-gray-700 dark:text-gray-300">Categorías</p>

    <!-- Contenedor del Carrusel -->
    <div class="mt-4 overflow-x-auto flex space-x-4 pb-4 scroll-smooth snap-x snap-mandatory">
      @foreach ($categorias as $categoria)
      <div class="flex-none w-32 snap-start">
        <a href="{{ route('cliente.pedidos.indexCategoria', [$categoria->id]) }}" class="flex items-center justify-center w-20 h-20 bg-red-500 hover:bg-red-600 text-white rounded-full shadow-lg transition-all duration-300">
          <i class="bx bx-category text-3xl"></i>
        </a>
        <span class="mt-2 text-gray-700 dark:text-gray-300 text-sm font-medium text-center">{{ $categoria->nombre }}</span>
      </div>
      @endforeach
    </div>


    <!-- Contenedor de productos -->
    <div class="mt-8 grid gap-6 sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
      @if ($productos->count())
      @foreach ($productos as $producto)
      <div class="max-w-xs rounded-lg overflow-hidden border border-gray-300 hover:border-gray-500 bg-white shadow-md dark:bg-gray-800 dark:border-gray-700 dark:text-white transition-all duration-300">
        <div class="relative w-full h-48">
          <iframe class="w-full h-full" src="{{ $producto->imagen }}" frameborder="0"></iframe>
        </div>
        <div class="p-4">
          <h3 class="text-lg font-semibold text-gray-600 dark:text-gray-300">
            <strong>Producto:</strong> {{ $producto->nombre }}
          </h3>
          <p class="text-gray-500 dark:text-gray-400 text-sm">{{ $producto->descripcion }}</p>
          @foreach ($marcas as $marca)
          @if ($marca->id == $producto->marca_id)
          <p class="text-gray-600 dark:text-gray-300 text-sm">
            <strong>Marca:</strong> {{ $marca->nombre }}
          </p>
          @endif
          @endforeach
          <p class="text-gray-600 dark:text-gray-300 text-sm"><strong>Stock:</strong> {{ $producto->stock }}</p>

          {!! Form::open(['autocomplete' => 'off']) !!}
          <input type="hidden" name="idpedido" id="idpedido" value="{{$producto->id}}" readonly required>
          <input type="text" class="w-full mt-2 p-2 border border-gray-400 rounded-md text-center bg-gray-100 dark:bg-gray-700 dark:border-gray-600 dark:text-white" name="cantidad" id="cantidad" placeholder=" -- Cantidad --" pattern="^[1-9]\d*(\.\d+)?$" autofocus required>
          @error('cantidad')
          <p class="text-red-500 text-sm">{{ $message }}</p>
          @enderror
          <p class="text-xl font-semibold text-gray-600 dark:text-gray-300 mt-2">{{ $producto->precio }} BS</p>

          <div class="flex flex-col gap-2 mt-4">
            <button type="submit" formaction="{{ route('cliente.pedidos.storeC', ['id' => $producto->id]) }}" class="flex items-center justify-center w-full bg-yellow-400 hover:bg-yellow-500 py-2 rounded-md transform transition duration-300 hover:scale-105">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
              </svg>
              Agregar a Carrito
            </button>
            <button type="submit" formaction="{{ route('cliente.pedidos.storeD', ['id' => $producto->id]) }}" class="flex items-center justify-center w-full bg-red-500 hover:bg-red-600 py-2 rounded-md transform transition duration-300 hover:scale-105">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C15.09 3.81 16.76 3 18.5 3 21.58 3 24 5.42 24 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
              </svg>
              Agregar a Deseos
            </button>
            <a href="https://wa.me/?text=Quiero%20este%20producto:%20{{ $producto->nombre }}" target="_blank" class="flex items-center justify-center w-full bg-green-500 hover:bg-green-600 py-2 rounded-md transform transition duration-300 hover:scale-105 text-white">
              <i class="bx bxl-whatsapp text-2xl mr-2"></i> Consultar por WhatsApp
            </a>
          </div>
          {!! Form::close() !!}
        </div>
      </div>
      @endforeach
    </div>

    <div class="mt-6 flex justify-center">
      {{ $productos->onEachSide(1)->links() }}
    </div>
    @else
    <div class="text-center bg-white dark:bg-gray-800 p-6 rounded-md shadow-md">
      <strong class="text-gray-800 dark:text-gray-300">No hay Productos...</strong>
    </div>
    @endif
  </div>
</div>
