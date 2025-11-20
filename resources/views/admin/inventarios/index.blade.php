@extends('adminlte::page')
@section('title', 'Gestionar Inventarios')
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
    <h1 class="text-3xl font-extrabold tracking-wide text-gray-900 dark:text-white mb-6 text-center transition-all">Lista de Inventario</h1>


    <div class="flex justify-between items-center mb-4">
      <!-- Reportes -->
      <div class="flex items-center space-x-3">
        <p class="text-gray-700 dark:text-gray-300 text-sm">Reportes:</p>
        <a href="{{ route('admin.PDF.empleados') }}" class="text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 transition-transform hover:scale-110">

          <i class="fa fa-download text-lg"></i> Descargar
        </a>
      </div>
      <!-- Botón Crear -->
      <a href="{{ route('admin.empleados.create') }}" class="text-orange-500 hover:text-orange-600 dark:text-orange-400 dark:hover:text-orange-300 transition-transform hover:scale-110">

        <i class="fa fa-plus text-lg"></i> Crear
      </a>

       <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalIngreso">Registrar Ingreso</button>
       <button class="btn btn-danger mb-3" data-bs-toggle="modal" data-bs-target="#modalEgreso">Registrar Egreso</button>


    </div>


  <table id="inventarios" class="w-full border border-gray-300 dark:border-gray-700 rounded-lg text-sm">

    <thead class="bg-gray-200 dark:bg-gray-900 text-gray-900 dark:text-gray-400 border-b dark:border-gray-700">
      <tr class="uppercase text-xs tracking-wider">


        <th class="px-4 py-3 text-left">Producto</th>
        <th class="px-4 py-3 text-left">Cantidad Inicial</th>
        <th class="px-4 py-3 text-left">Ingresos</th>
        <th class="px-4 py-3 text-left">Egresos</th>
        <th class="px-4 py-3 text-left">Stock Final</th>
        <th class="px-4 py-3 text-left">Proveedor</th>
      </tr>
    </thead>
    <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-300 dark:divide-gray-700">

      @foreach($productos as $producto)
        <tr class="hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors duration-200">

       <td class="px-4 py-3">{{ $producto->nombre }}</td>
       <td class="px-4 py-3">{{ $producto->cantidad_inicial }}</td>
       <td class="px-4 py-3">{{ $producto->ingresos }}</td>
       <td class="px-4 py-3">{{ $producto->egresos }}</td>
       <td class="px-4 py-3">{{ $producto->stock_final }}</td>
       <td class="px-4 py-3">{{ $producto->proveedor->nombre ?? 'N/A' }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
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
    if (!$.fn.DataTable.isDataTable("#inventarios")) {

      let table = $("#inventarios").DataTable({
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




<!-- Modal Ingreso -->
<div class="modal fade" id="modalIngreso" tabindex="-1" aria-labelledby="modalIngresoLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalIngresoLabel">Registrar Ingreso</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="{{ route('admin.inventarios.storeIngreso') }}" method="POST">
          @csrf
          <div class="mb-3">
            <label for="producto_id" class="form-label">Producto</label>
            <select class="form-control" name="producto_id" required>
              @foreach($productos as $producto)
              <option value="{{ $producto->id }}">{{ $producto->nombre }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label for="cantidad" class="form-label">Cantidad</label>
            <input type="number" class="form-control" name="cantidad" required>
          </div>
          <div class="mb-3">
            <label for="costo_unitario" class="form-label">Costo Unitario</label>
            <input type="number" class="form-control" name="costo_unitario" required>
          </div>
          <div class="mb-3">
            <label for="proveedor_id" class="form-label">Proveedor</label>
            <select class="form-control" name="proveedor_id" required>
              @foreach($proveedores as $proveedor)
              <option value="{{ $proveedor->id }}">{{ $proveedor->nombre }}</option>
              @endforeach
            </select>
          </div>
          <button type="submit" class="btn btn-primary">Registrar</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

