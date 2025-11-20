<div class="min-h-screen bg-pink-100 dark:bg-gray-900 py-4 px-4 sm:px-6 lg:px-8">

  <!-- Contenido Principal -->
  <div class="max-w-7xl mx-auto">
    <!-- Buscador -->
    <div class="relative mb-8 w-full max-w-2xl mx-auto">
      <div class="relative">
        <input type="text" wire:model="search" id="buscador" name="buscador" class="w-full p-4 pl-12 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white text-gray-900 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:focus:ring-blue-600 shadow-sm transition-all duration-200" placeholder="Buscar productos..." required aria-label="Buscar productos">
        <i class="bx bx-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-500 dark:text-gray-400 text-xl"></i>
      </div>
    </div>
    <!-- Categorías -->
    <div class="mb-8 text-center">
      <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200 mb-6">Explora por Categorías</h2>
      <!-- Contenedor del Carrusel -->
      <div class="relative">
        <div class="overflow-x-auto pb-6 scroll-smooth snap-x snap-mandatory scrollbar-hide">
          <div class="inline-flex space-x-6 px-2">
            @foreach ($categorias as $categoria)
            <div class="flex flex-col items-center snap-start min-w-[100px]">
              <a href="{{ route('cliente.pedidos.indexCategoria', [$categoria->id]) }}" class="flex items-center justify-center w-16 h-16 sm:w-20 sm:h-20 bg-gradient-to-br from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white rounded-full shadow-lg transition-all duration-300 transform hover:scale-105" aria-label="{{ $categoria->nombre }}">
                <i class="bx bx-category text-2xl sm:text-3xl"></i>
              </a>
              <span class="mt-3 text-gray-700 dark:text-gray-300 text-sm font-medium text-center truncate max-w-[90px]">{{ $categoria->nombre }}</span>
            </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>

    <!-- Contenedor de productos -->
    <section class="mb-12">
      @if ($productos->count())
      <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200 mb-6 text-center">Nuestros Productos</h2>
      <div class="grid gap-6 sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5">
        @foreach ($productos as $producto)
        <article class="relative rounded-xl overflow-hidden border border-gray-200 hover:border-gray-400 dark:hover:border-gray-500 bg-white shadow-lg hover:shadow-xl dark:bg-gray-800 dark:border-gray-700 transition-all duration-300 transform hover:-translate-y-1">
          <!-- Imagen del producto -->
          <div class="relative w-full h-48 sm:h-56 bg-gray-100 dark:bg-gray-700">
            <iframe class="w-full h-full object-cover" src="{{ $producto->imagen }}" frameborder="0" loading="lazy" aria-label="Imagen de {{ $producto->nombre }}"></iframe>
          </div>

          <!-- Badge de stock -->
          <div class="absolute top-3 right-3 bg-green-500 text-white text-xs font-bold px-2 py-1 rounded-full">
            {{ $producto->stock }} disponibles
          </div>

          <!-- Detalles del producto -->
          <div class="p-4">
            <h3 class="text-lg font-bold text-gray-800 dark:text-gray-200 mb-2">
              {{ $producto->nombre }}
            </h3>
            <p class="text-gray-600 dark:text-gray-400 text-sm mb-3 line-clamp-2">
              {{ $producto->descripcion }}
            </p>

            @foreach ($marcas as $marca)
            @if ($marca->id == $producto->marca_id)
            <p class="text-sm text-gray-700 dark:text-gray-300 mb-2">
              <span class="font-semibold">Marca:</span> {{ $marca->nombre }}
            </p>
            @endif
            @endforeach

            <p class="text-xl font-bold text-blue-600 dark:text-blue-400 mt-3 mb-4">
              {{ $producto->precio }} BS
            </p>

            {!! Form::open(['autocomplete' => 'off', 'class' => 'mt-4']) !!}
            <input type="hidden" name="idpedido" id="idpedido" value="{{$producto->id}}" readonly required>

            <div class="mb-4">
              <input type="text" name="cantidad" id="cantidad" placeholder="Cantidad" pattern="^[1-9]$" maxlength="1" required aria-label="Cantidad" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 dark:border-gray-600 dark:text-white text-center">
              @error('cantidad')
              <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
              @enderror
            </div>
            <!-- Botones de acción -->
            <div class="flex justify-between space-x-2">
              <!-- Carrito -->
              <button type="submit" formaction="{{ route('cliente.pedidos.storeC', ['id' => $producto->id]) }}" class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white font-medium py-2 px-4 rounded-lg transition-all duration-300 flex items-center justify-center" aria-label="Agregar al carrito">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <span class="hidden sm:inline">Carrito</span>
              </button>

              <!-- Favoritos -->
              <button type="submit" formaction="{{ route('cliente.pedidos.storeD', ['id' => $producto->id]) }}" class="flex-1 bg-red-500 hover:bg-red-600 text-white font-medium py-2 px-4 rounded-lg transition-all duration-300 flex items-center justify-center" aria-label="Guardar en favoritos">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                </svg>
                <span class="hidden sm:inline">Favoritos</span>
              </button>

              <!-- WhatsApp -->
              <a href="https://wa.me/?text=Quiero%20este%20producto:%20{{ $producto->nombre }}" target="_blank" rel="noopener noreferrer" class="flex-1 bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-4 rounded-lg transition-all duration-300 flex items-center justify-center" aria-label="Consultar por WhatsApp">
                <i class="bx bxl-whatsapp text-xl mr-1"></i>
                <span class="hidden sm:inline">WhatsApp</span>
              </a>
            </div>
            {!! Form::close() !!}
          </div>
        </article>
        @endforeach
      </div>

      <!-- Paginación -->
      <div class="mt-10 flex justify-center">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-4 inline-flex space-x-1">
          {{ $productos->onEachSide(1)->links('pagination::tailwind') }}
        </div>
      </div>
      @else
      <div class="text-center bg-white dark:bg-gray-800 p-8 rounded-xl shadow-lg max-w-2xl mx-auto">
        <div class="text-gray-400 dark:text-gray-500 mb-4">
          <i class="bx bx-package text-6xl"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-800 dark:text-gray-200 mb-2">No hay productos disponibles</h3>
        <p class="text-gray-600 dark:text-gray-400">Pronto tendremos nuevos productos para ti.</p>
      </div>
      @endif
    </section>
  </div>
</div>
