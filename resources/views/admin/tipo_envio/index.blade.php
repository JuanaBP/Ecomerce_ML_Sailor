@extends('adminlte::page')
@section('title', 'Gestionar Ventas de Pedidos - Envios')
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

{{-- Tarjeta de formulario --}}
<div class="max-w-4xl mx-auto mt-6 p-6 rounded-lg shadow-lg transition-all bg-gray-50 dark:bg-gray-900">
  <h1 class="text-3xl font-extrabold tracking-wide text-gray-900 dark:text-white mb-6 text-center transition-all">Lista de Tipos de Envio</h1>
    <div class="flex justify-between items-center mb-4">
      <!-- Reportes -->
      <div class="flex items-center space-x-3">
        <p class="text-gray-700 dark:text-gray-300 text-sm">Reportes:</p>
        <a href="{{ route('admin.PDF.usuarios') }}" class="text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 transition-transform hover:scale-110">
          <i class="fa fa-download text-lg"></i> Descargar
        </a>
      </div>
      <!-- Botón Crear -->
      <a href="{{route('admin.tipo_envios.create')}}" class="text-orange-500 hover:text-orange-600 dark:text-orange-400 dark:hover:text-orange-300 transition-transform hover:scale-110">
        <i class="fa fa-plus text-lg"></i> Crear
      </a>
    </div>

    <div class="overflow-x-auto rounded-lg shadow-md">
      <table id="tipos" class="w-full border border-gray-300 dark:border-gray-700 rounded-lg text-sm">
        <thead class="bg-gray-200 dark:bg-gray-900 text-gray-900 dark:text-gray-400 border-b dark:border-gray-700">
          <tr class="uppercase text-xs tracking-wider">
        <th class="px-4 py-3 text-left">ID</th>
        <th class="px-4 py-3 text-left">Nombre</th>
        <th class="px-4 py-3 text-left">Email</th>
        <th class="px-4 py-3 text-left"></th>
        <th class="px-4 py-3 text-left"></th>
      </tr>
    </thead>
        <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-300 dark:divide-gray-700">

      @foreach($tipos as $tipo)
          <tr class="hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors duration-200">

        <td class="px-4 py-3">{{$tipo->id}}</td>
        <td class="px-4 py-3">{{$tipo->nombre}}</td>
        <td class="px-4 py-3">{{$tipo->descripcion}}</td>


        <td width="10px">
          <a class="btn btn-outline-primary" href="{{route('admin.tipo_envios.edit', $tipo)}}">
            <i class="material-icons fa fa-pen"></i>
          </a>
        </td>

        <td width="10px">
          <form action="{{ route('admin.tipo_envios.destroy', $tipo->id )}}" method="POST" onsubmit="return confirm('¿Estas seguro de eliminar: {{$tipo->nombre}}?')">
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
</div>

 @stop
 @section('css')
 {{-- <link rel="stylesheet" href="https://cdn.datatables.net/1.10.23/css/dataTables.bootstrap5.min.css"> --}}
 @stop

 @section('js')
 <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
 <script src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>
 <script src="https://cdn.datatables.net/1.10.23/js/dataTables.bootstrap5.min.js"></script>
 <!-- Estilos para mejorar la apariencia -->

 <script>
   $(document).ready(function() {
     if (!$.fn.DataTable.isDataTable("#tipos")) {

       let table = $("#tipos").DataTable({
         responsive: true
         , autoWidth: false
         , lengthChange: true
         , pageLength: 10
         , language: {
           search: "Buscar:"
           , lengthMenu: "Mostrar _MENU_ registros"
           , info: "Mostrando _START_ a _END_ de _TOTAL_ registros"
           , infoEmpty: "No hay registros"
           , infoFiltered: "(filtrado de _MAX_ registros)"
           , paginate: {
             first: "Primero"
             , last: "Último"
             , next: "→"
             , previous: "←"
           }
         }
       });

       // Filtro personalizado por nombre
       $("#filterName").on("keyup", function() {
         table.column(1).search(this.value).draw();
       });
     }
   });

 </script>
 @stop

