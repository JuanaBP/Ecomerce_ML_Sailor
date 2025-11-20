@extends('layouts.cliente')
@section('title', 'Lista Pedidos')
@section('content_header')
<a class="bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded text-sm float-right" href="{{ route('admin.pedidos.create') }}">
  <i class="fa fa-plus"></i> Nuevo Pedido
</a>
<h1 class="text-xl font-bold">Lista de Pedidos</h1>
<div class="flex items-center space-x-4 mt-4">
  <p class="text-gray-700 dark:text-gray-300">Reportes en:</p>
  <a class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded text-sm" href="{{ route('admin.PDF.usuarios') }}">
    <i class="fa fa-download"></i> PDF
  </a>
</div>
@stop

@section('content')
@if (session('info'))
<div class="bg-green-200 text-green-800 p-3 rounded mb-4">
  <strong>{{ session('info') }}</strong>
</div>
@endif
@if (session('info2'))
<div class="bg-red-200 text-red-800 p-3 rounded mb-4">
  <strong>{{ session('info2') }}</strong>
</div>
@endif
<h1 class="text-center text-3xl font-extrabold text-pink-600 mb-2">Mis Pedidos</h1>
<h2 class="text-center text-base text-gray-500 mb-4">Página actual: {{ $cantidad }}</h2>

<div class="overflow-x-auto rounded-lg shadow-md">
  <table class="min-w-full text-sm bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700">
    <thead class="bg-pink-500 text-white uppercase text-xs font-semibold tracking-wider">
      <tr>
        <th class="px-4 py-3 text-left">ID</th>
        <th class="px-4 py-3 text-left">Cliente</th>
        <th class="px-4 py-3 text-left">Dirección</th>
        <th class="px-4 py-3 text-left">Fecha</th>
        <th class="px-4 py-3 text-left">Total</th>
        <th class="px-4 py-3 text-left">Entrega</th>
        <th class="px-4 py-3 text-left">Pago</th>
        <th class="px-4 py-3 text-center">Productos</th>
        <th class="px-4 py-3 text-center">Detalle</th>
        <th class="px-4 py-3 text-center">Eliminar</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-gray-200 dark:divide-gray-800 text-gray-700 dark:text-gray-200">
      @foreach ($pedidos as $pedido)
      <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition duration-200">
        <td class="px-4 py-3">{{ $pedido->id }}</td>

        @foreach ($clientes as $cliente)
        @if ($cliente->id == $pedido->cliente_id)
        <td class="px-4 py-3">{{ $cliente->name }}</td>
        @endif
        @endforeach

        <td class="px-4 py-3">{{ $pedido->direccion }}</td>
        <td class="px-4 py-3">{{ $pedido->fecha_pedido }}</td>
        <td class="px-4 py-3 font-bold text-green-600">Bs. {{ $pedido->total }}</td>

        <td class="px-4 py-3">
          @if ($pedido->estado == 'En espera')
          <span class="bg-yellow-100 text-yellow-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">En espera</span>
          @elseif ($pedido->estado == 'Entregado')
          <span class="bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Entregado</span>
          @endif
        </td>

        <td class="px-4 py-3">
          @if ($pedido->estado_pago == 'Impagado')
          <button class="bg-gray-800 text-white text-xs px-3 py-1 rounded-full btnGenerarQr" url="{{ route('admin.generarQr') }}" value="{{ $pedido->id }}">
            <i class="fa fa-qrcode mr-1"></i> Pagar
          </button>
          @elseif ($pedido->estado_pago == 'Pagado')
          <a href="{{ route('cliente.PDF.FacturaCliente', $pedido->id) }}" class="bg-blue-600 hover:bg-blue-700 text-white text-xs px-3 py-1 rounded-full">
            <i class="fa fa-print mr-1"></i> Factura
          </a>
          @endif
        </td>

        <td class="px-4 py-3 text-center">
          @if ($pedido->estado_pago == 'Impagado')
          <a href="{{ route('cliente.pedidos.indexP', $pedido->id) }}" class="text-indigo-500 hover:underline">
            <i class="fas fa-shopping-cart"></i>
          </a>
          @endif
        </td>

        <td class="px-4 py-3 text-center">
          <a href="{{ route('cliente.pedidos.show', $pedido->id) }}" class="text-purple-500 hover:underline">
            <i class="fas fa-file-alt"></i>
          </a>
        </td>

        <td class="px-4 py-3 text-center">
          @if ($pedido->estado_pago == 'Impagado')
          <form action="{{ route('admin.pedidos.destroy', $pedido->id) }}" method="POST" onsubmit="return confirm('¿Eliminar pedido {{ $pedido->id }}?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-red-500 hover:text-red-700">
              <i class="fa fa-trash"></i>
            </button>
          </form>
          @endif
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>



<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg ">
    <!-- modal-lg para un modal grande -->
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="msmModal" class="modal-title text-center w-100">
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">X</button>
      </div>
      <div class="modal-body d-flex align-items-center justify-content-center">
        <img id="imagenModal" src="" class="img-fluid" alt="Imagen Grande" style="max-width: 100%; max-height: 400px;">
        <!-- Ajusta el tamaño según tus necesidades -->
      </div>
    </div>
  </div>
</div>

@stop
@section('css')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.23/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
@stop

@section('js')
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.23/js/dataTables.bootstrap5.min.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
  $(document).ready(function() {
    $('#pedidos').DataTable();
  });

</script>

<script>
  function generarQr(id, url) {
    // Datos que deseas enviar en la solicitud
    var datos = {
      pedido_id: id
    , };
    // Realizar la solicitud AJAX POST
    console.log(datos)
    $.ajax({
      type: "POST"
      , url: url, // Reemplaza con la URL de tu API
      data: datos
      , success: function(respuesta) {
        console.log("Solicitud exitosa:", respuesta);
        if (respuesta['error'] != null) {
          $('#msmModal').text(respuesta['error']);
          $('#imagenModal').attr('src'
            , 'https://img.freepik.com/vector-premium/ilustracion-llorar-codigo-qr-lindo-bebe_152558-82202.jpg?w=2000'
          );
          $('#exampleModal').modal('show');
        } else {
          if (respuesta['img'] != null) {
            $('#imagenModal').attr('src', respuesta['img']);
            $('#msmModal').text('PAGUE CON QR !!!');
            $('#exampleModal').modal('show');
          }
        }
      }
      , error: function(error) {
        console.error("Error en la solicitud:", error);
      }
    });
  }

  $(document).ready(function() {
    $(".btnGenerarQr").on("click", function() {
      var id = $(this).val();

      var url = $(this).attr("url");
      $('#msmModal').text('Generando QR. Por favor, espera...');
      $('#imagenModal').attr('src', 'https://complemedical.s3.amazonaws.com/generando.gif');
      $('#exampleModal').modal('show');
      generarQr(id, url);
    });
  });
</script>
@stop

