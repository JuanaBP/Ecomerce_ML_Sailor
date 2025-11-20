@extends('adminlte::page')
@section('title', 'Gestionar Compra de Detalle')
@section('content_header')
@extends('componentes.headadmin')
@extends('componentes.headeradmin')
@stop
<div id="contenedorPrincipal">
  @section('content')

  {{-- Mensaje de éxito --}}
  @if(session('info'))
  <div class="bg-green-500 text-white text-sm p-3 rounded-md shadow-md text-center mb-4 animate-fade-in">
    <strong>{{ session('info') }}</strong>
  </div>
  @endif


<a class="btn btn-success btn-sm float-right" href="{{route('admin.detalle_productos.create')}}">
  <i class="material-icons fa fa-plus"> Nueva compra </i>
</a>

  {{-- Tarjeta de formulario --}}
  <div class="max-w-4xl mx-auto mt-6 p-6 rounded-lg shadow-lg transition-all bg-gray-50 dark:bg-gray-900">
    <h1 class="text-3xl font-extrabold tracking-wide text-gray-900 dark:text-white mb-6 text-center transition-all">Lista de las Compras</h1>
    <div class="flex justify-between items-center mb-4">
      <!-- Reportes -->
      <div class="flex items-center space-x-3">
        <p class="text-gray-700 dark:text-gray-300 text-sm">Reportes:</p>
        <a href="{{ route('admin.PDF.empleados') }}" class="text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 transition-transform hover:scale-110">

          <i class="fa fa-download text-lg"></i> Descargar
        </a>
      </div>
      <!-- Botón Crear -->
      <a href="{{route('admin.detalle_productos.create')}}" class="text-orange-500 hover:text-orange-600 dark:text-orange-400 dark:hover:text-orange-300 transition-transform hover:scale-110">


        <i class="fa fa-plus text-lg"></i> Crear
      </a>
    </div>


<div class="overflow-x-auto rounded-lg shadow-md">
      <table id="detalle_productos" class="w-full border border-gray-300 dark:border-gray-700 rounded-lg text-sm">
        <thead class="bg-gray-200 dark:bg-gray-900 text-gray-900 dark:text-gray-400 border-b dark:border-gray-700">
          <tr class="uppercase text-xs tracking-wider">
         <th class="px-4 py-3 text-left">ID</th>
         <th class="px-4 py-3 text-left">Proveedor</th>
         <th class="px-4 py-3 text-left">Producto</th>
         <th class="px-4 py-3 text-left">Cantidad</th>
         <th class="px-4 py-3 text-left">Precio</th>
         <th class="px-4 py-3 text-left"></th>
         <th class="px-4 py-3 text-left"></th>
      </tr>
    </thead>
    <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-300 dark:divide-gray-700">

      @foreach ($detalles as $detalle)
     <tr class="hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors duration-200">

         <td class="px-4 py-3">{{ $detalle->id }}</td>

        @foreach ($proveedor as $prov)
        @if ($prov->id == $detalle->proveedor_id)
         <td class="px-4 py-3">{{ $prov->nombre }}</td>
        @endif
        @endforeach
        @foreach ($producto as $prod)
        @if ($prod->id == $detalle->producto_id)
         <td class="px-4 py-3">{{ $prod->nombre }}</td>
        @endif
        @endforeach
         <td class="px-4 py-3">{{ $detalle->cantidad }}</td>
         <td class="px-4 py-3">{{ $detalle->precio }}</td>
        <td width="10px">
          <a class="btn btn-outline-primary" href="{{ route('admin.detalle_productos.edit', $detalle) }}">
            <i class="material-icons fa fa-pen"></i>
          </a>
        </td>
        <td width="10px">
          <form action="{{ route('admin.detalle_productos.destroy', $detalle) }}" method="POST" onsubmit="return confirm('¿Estas seguro de eliminar la detalle de compra:  {{ $detalle->id }} ?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-outline-danger" type="" rel="tooltip">
              <i class="material-icons fa fa-trash"></i>
            </button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@stop
@section('css')
<link rel="stylesheet" href="/css/admin_custom.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.23/css/dataTables.bootstrap5.min.css">
@stop

@section('js')
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.23/js/dataTables.bootstrap5.min.js"></script>
<script>
  $(document).ready(function() {
    $('#detalle_productos').DataTable();
  });
</script>

@stop
