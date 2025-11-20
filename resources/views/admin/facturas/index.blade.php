@extends('adminlte::page')
@section('title', 'Gestionar Factura')
@section('content_header')
@include('componentes.headadmin')
@include('componentes.headeradmin')
@stop

<div id="contenedorPrincipal">
  @section('content')
  @if (session('info'))
  <div class="alert alert-success">
    <strong> {{ session('info') }}</strong>
  </div>
  @endif


{{-- Tarjeta de formulario --}}
<div class="max-w-4xl mx-auto mt-6 p-6 rounded-lg shadow-lg transition-all bg-gray-50 dark:bg-gray-900">
  <h1 class="text-3xl font-extrabold tracking-wide text-gray-900 dark:text-white mb-6 text-center transition-all">Lista de Facturas</h1>
    <div class="flex justify-between items-center mb-4">
      <!-- Reportes -->
      <div class="flex items-center space-x-3">
        <p class="text-gray-700 dark:text-gray-300 text-sm">Reportes:</p>
        <a href="{{ route('admin.PDF.clientes') }}" class="text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 transition-transform hover:scale-110">

          <i class="fa fa-download text-lg"></i> Descargar
        </a>
      </div>
      <!-- Botón Crear -->
      <a href="{{ route('admin.facturas.create') }}" class="text-orange-500 hover:text-orange-600 dark:text-orange-400 dark:hover:text-orange-300 transition-transform hover:scale-110">
        <i class="fa fa-plus text-lg"></i> Crear
      </a>
    </div>

    <div class="overflow-x-auto rounded-lg shadow-md">
      <table id="facturas" class="w-full border border-gray-300 dark:border-gray-700 rounded-lg text-sm">
        <thead class="bg-gray-200 dark:bg-gray-900 text-gray-900 dark:text-gray-400 border-b dark:border-gray-700">
          <tr class="uppercase text-xs tracking-wider">

            <th class="px-4 py-3 text-left">ID</th>
            <th class="px-4 py-3 text-left">Nit</th>
            <th class="px-4 py-3 text-left">Nro Pedido</th>
            <th class="px-4 py-3 text-left">Cliente</th>
            <th class="px-4 py-3 text-left">Subtotal</th>
            <th class="px-4 py-3 text-left">Total</th>
            <th class="px-4 py-3 text-left">Imprimir</th>
            <th class="px-4 py-3 text-left"></th>
          </tr>
        </thead>
 <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-300 dark:divide-gray-700">


          @foreach ($facturas as $factura)
          <tr class="hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors duration-200">

            <td class="px-4 py-3">{{ $factura->id }}</td>
            <td class="px-4 py-3">{{ $factura->nit }}</td>
            <td class="px-4 py-3">{{ $factura->pedido_id }}</td>
            @foreach ($pedidos as $pedido)
            @if ($pedido->id == $factura->pedido_id)
            @foreach ($clientes as $cliente)
            @if ($cliente->id == $pedido->cliente_id)
            <td class="px-4 py-3">{{ $cliente->name }}</td>
            @endif
            @endforeach
            @endif
            @endforeach

            <td class="px-4 py-3">{{ $factura->pago_neto }}</td>
            <td class="px-4 py-3">{{ $factura->pago_total }}</td>

            <td width="10px">
              <a class="btn btn-outline-info" href="{{ route('admin.PDF.factura', $factura->id) }}">
                <i class="material-icons fa fa-file-pdf"></i>
              </a>
            </td>


            <td width="10px">
              <form action="{{ route('admin.facturas.destroy', $factura->id) }}" method="POST" onsubmit="return confirm('¿Estas seguro de eliminar La factura Nro: {{ $factura->id }}?')">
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
        $('#facturas').DataTable();
      });

    </script>



    @yield('css')

    @yield('js')

    @stop
