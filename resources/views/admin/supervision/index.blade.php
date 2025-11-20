@extends('adminlte::page')
@section('title', 'Gestionar Factura')
@section('content_header')
@include('componentes.headadmin')
@include('componentes.headeradmin')
@include('componentes.chatadmin')
@stop
<div id="contenedorPrincipal">
  @section('content')
  @if (session('info'))
  <div class="alert alert-success">
    <strong> {{ session('info') }}</strong>
  </div>
  @endif
  <!-- ApexCharts CDN -->
  <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
  <!-- Agregar los estilos de Bootstrap Select -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.1/dist/css/bootstrap-select.min.css">
  <!-- Agregar los scripts de Bootstrap Select -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.1/dist/js/bootstrap-select.min.js"></script>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
  <!-- Botón para capturar -->
  <button id="captureBtn" class="bg-blue-500 text-white px-6 py-2 rounded mt-6 hover:bg-blue-700 transition duration-200">General PDF</button>
  <!-- Botón para generar el PDF con base64 -->
  <button id="downloadPdfBtn" class="bg-green-500 text-white px-6 py-2 rounded mt-6 hover:bg-green-700 transition duration-200 hidden">Descagar PDF</button>
  <!-- Área para mostrar el base64 generado -->
  <textarea id="base64Output" hidden class="w-full h-24 mt-6 p-2 border border-gray-300 rounded" readonly></textarea>
  <!-- Alerta -->
  <div id="alertContainer" class="hidden mt-6 p-4 border rounded"></div>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>


  <script>
    // Cuando se hace clic en el botón "Capturar"
    document.getElementById('captureBtn').addEventListener('click', function() {
      // Capturar el contenido del div con id "capture"
      html2canvas(document.getElementById('capture')).then(function(canvas) {
        // Convertir el canvas a base64 (esto genera la cadena data:image/png;base64,...)
        var base64Image = canvas.toDataURL('image/png');
        // Mostrar el base64 en el textarea
        document.getElementById('base64Output').value = base64Image;

        // Crear enlace para descargar la imagen
        var downloadLink = document.createElement('a');
        downloadLink.href = base64Image;
        downloadLink.download = 'captura.png'; // Nombre de la imagen a descargar
        downloadLink.textContent = 'Haz clic aquí para descargar la imagen';
        document.body.appendChild(downloadLink); // Agregar el enlace al DOM

        // Mostrar alerta de éxito
        var alertContainer = document.getElementById('alertContainer');
        alertContainer.classList.remove('hidden');
        alertContainer.classList.add('bg-green-100', 'border-green-500', 'text-green-700');
        alertContainer.textContent = '¡Base64 generado con éxito!';

        // Crear botón para copiar el base64 al portapapeles
        var copyButton = document.createElement('button');
        copyButton.textContent = 'Copiar Base64';
        copyButton.onclick = function() {
          navigator.clipboard.writeText(base64Image).then(function() {
            alert('Base64 copiado al portapapeles');
          }).catch(function(error) {
            alert('Error al copiar: ' + error);
          });
        };
        document.body.appendChild(copyButton); // Agregar el botón de copiar

        // Mostrar el botón de descarga de PDF
        document.getElementById('downloadPdfBtn').classList.remove('hidden');
      }).catch(function(error) {
        console.error('Error al capturar la sección:', error);

        // Mostrar alerta de error
        var alertContainer = document.getElementById('alertContainer');
        alertContainer.classList.remove('hidden');
        alertContainer.classList.add('bg-red-100', 'border-red-500', 'text-red-700');
        alertContainer.textContent = 'Hubo un error al generar el base64.';
      });
    });

    // Cuando se hace clic en el botón para generar el PDF
    document.getElementById('downloadPdfBtn').addEventListener('click', function() {
      var base64Image = document.getElementById('base64Output').value;

      // Crear un nuevo documento PDF
      const {
        jsPDF
      } = window.jspdf;
      const doc = new jsPDF();

      // Agregar la imagen base64 al PDF
      doc.addImage(base64Image, 'PNG', 10, 10, 180, 160); // (base64, formato, x, y, ancho, alto)

      // Descargar el PDF
      doc.save('captura.pdf');
    });

  </script>

  <!-- Mensaje de éxito -->
  @if (session('info'))
  <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
    {{ session('info') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  @endif
  <!-- Mensaje de error -->
  @if (session('error'))
  <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  @endif

  {{-- Tarjeta de formulario --}}
  <div class="max-w-4xl mx-auto mt-6 p-6 rounded-lg shadow-lg transition-all bg-gray-50 dark:bg-gray-900">
    <h1 class="text-3xl font-extrabold tracking-wide text-gray-900 dark:text-white mb-6 text-center transition-all">Reporte </h1>



    <div class="mx-auto mt-4 p-4" id="capture">
      <!-- Input para seleccionar el rango de fechas -->
      <div class="flex items-center space-x-4 mb-4">
        <div>
          <label for="startDate" class="text-gray-800 dark:text-white">Fecha Desde:</label>
          <input type="date" id="startDate" class="form-input mt-2" />
        </div>
        <div>
          <label for="endDate" class="text-gray-800 dark:text-white">Fecha Hasta:</label>
          <input type="date" id="endDate" class="form-input mt-2" />
        </div>
        <!-- Botón para iniciar el reporte -->
        <button id="generateReport" class="bg-blue-600 text-white hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-400 px-4 py-2 rounded-lg mt-2">
          Iniciar Reporte
        </button>
      </div>

      <!-- Gráficos -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="md:col-span-2 bg-white dark:bg-gray-900 shadow-lg rounded-lg p-6">
          <h5 class="text-2xl font-semibold text-gray-800 dark:text-white mb-4">Total de Ventas por Mes</h5>
          <p class="text-gray-600 dark:text-gray-400 text-sm mb-2">Muestra el número total de ventas realizadas en cada mes durante el año.</p>
          <div id="apexchart" class="bg-gray-100 dark:bg-gray-700 p-4 rounded-lg"></div>
        </div>

        <div class="bg-white dark:bg-gray-900 shadow-lg rounded-lg p-6">
          <h5 class="text-2xl font-semibold text-gray-800 dark:text-white mb-4">Total de Ingresos por Mes</h5>
          <p class="text-gray-600 dark:text-gray-400 text-sm mb-2">Muestra el total de ingresos obtenidos mes a mes durante el año.</p>
          <div id="lineChart" class="bg-gray-100 dark:bg-gray-700 p-4 rounded-lg"></div>
        </div>

        <div class="bg-white dark:bg-gray-900 shadow-lg rounded-lg p-6">
          <h5 class="text-2xl font-semibold text-gray-800 dark:text-white mb-4">Productos Más Vendidos</h5>
          <p class="text-gray-600 dark:text-gray-400 text-sm mb-2">Muestra los productos más vendidos en términos de cantidad.</p>
          <div id="donutChart" class="bg-gray-100 dark:bg-gray-700 p-4 rounded-lg"></div>
        </div>
      </div>
    </div>

  </div>



</div>

@stop

@section('css')
@stop

@section('js')

<script>
  $(document).ready(function() {
    $('#supervision').DataTable();
  });

</script>


<script>
  var mesesCompletos = @json($mesesCompletos);
  const pedidosxmes = Object.values(mesesCompletos);

  var options = {
    chart: {
      type: 'bar'
      , height: 350
      , toolbar: {
        show: false
      }
    }
    , plotOptions: {
      bar: {
        horizontal: false
        , columnWidth: '55%'
        , endingShape: 'rounded'
      }
    }
    , dataLabels: {
      enabled: false
    }
    , stroke: {
      show: true
      , width: 2
      , colors: ['transparent']
    }
    , series: [{
      name: 'Ventas'
      , data: pedidosxmes
    }]
    , xaxis: {
      categories: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic']
      , title: {
        text: 'Meses del Año'
        , style: {
          fontSize: '14px'
          , fontWeight: 'bold'
          , color: '#333'
        }
      }
    }
    , yaxis: {
      title: {
        text: 'Cantidad de Ventas'
        , style: {
          fontSize: '14px'
          , fontWeight: 'bold'
          , color: '#333'
        }
      }
      , labels: {
        formatter: function(value) {
          return value.toLocaleString(); // Muestra el número con separador de miles
        }
      }
    }
    , fill: {
      opacity: 1
      , colors: ['#FF4560'] // Color distintivo para las barras
    }
    , tooltip: {
      y: {
        formatter: function(val) {
          return "Ventas: " + val.toLocaleString() + " unidades"; // Mostrar más detalles en el tooltip
        }
      }
      , x: {
        formatter: function(val) {
          return 'Mes: ' + val; // Muestra el mes en el tooltip
        }
      }
    }
    , grid: {
      show: true
      , borderColor: '#ddd'
      , strokeDashArray: 5
    }
  };

  var chart = new ApexCharts(document.querySelector("#apexchart"), options);
  chart.render();



  var ingresosPorMes = @json($ingresoxmes);
  const ingreso = Object.values(ingresosPorMes);


  var lineOptions = {
    chart: {
      height: 350
      , type: 'line'
      , toolbar: {
        show: false
      }
    }
    , series: [{
      name: "Ingresos"
      , data: ingreso
    }]
    , xaxis: {
      categories: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic']
      , title: {
        text: 'Meses del Año'
        , style: {
          fontSize: '14px'
          , fontWeight: 'bold'
          , color: '#333'
        }
      }
    }
    , yaxis: {
      title: {
        text: 'Monto ($)'
        , style: {
          fontSize: '14px'
          , fontWeight: 'bold'
          , color: '#333'
        }
      }
      , labels: {
        formatter: function(value) {
          return "$" + value.toLocaleString(); // Agrega signo "$" y separador de miles
        }
      }
    }
    , tooltip: {
      y: {
        formatter: function(val) {
          return "$" + val.toLocaleString(); // Muestra el valor con el signo "$"
        }
      }
      , x: {
        formatter: function(val) {
          return 'Mes: ' + val; // Muestra el mes en el tooltip
        }
      }
    }
    , stroke: {
      curve: 'smooth'
      , width: 3
    }
    , markers: {
      size: 6
      , colors: ['#FF4560']
      , strokeColor: '#fff'
      , strokeWidth: 2
    }
    , grid: {
      show: true
      , borderColor: '#ddd'
      , strokeDashArray: 5
    }
  };

  var lineChart = new ApexCharts(document.querySelector("#lineChart"), lineOptions);
  lineChart.render();


  var topProductosJSON = @json($topProductos);
  var nombresProductos = []
    , cantidadesProductos = [];

  for (var i = 0; i < topProductosJSON.length; i++) {
    nombresProductos.push(topProductosJSON[i].nombre);
    cantidadesProductos.push(topProductosJSON[i].cantidad);
  }

  var donutOptions = {
    chart: {
      height: 500, // Aumentamos la altura del gráfico de dona
      type: 'donut'
    }
    , series: cantidadesProductos
    , labels: nombresProductos
    , colors: ['#FF4560', '#008FFB', '#00E396', '#FEB019', '#775DD0', '#4CAF50', '#FFC107', '#9C27B0']
  };
  var donutChart = new ApexCharts(document.querySelector("#donutChart"), donutOptions);
  donutChart.render();
</script>
@stop
