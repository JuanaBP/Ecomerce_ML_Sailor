@extends('adminlte::page')

@section('title', 'Admin Reporte')

@section('content_header')
@extends('componentes.headadmin')
@extends('componentes.headeradmin')


@stop


<div id="contenedorPrincipal">
  @section('content')
  <!-- Barra de navegación -->
  <h1>Mi Dashboard - Reporte</h1>
  <!-- Contenido del dashboard -->
  <div class="card mt-4">
    <div class="row">

      <div class="col-md-6">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Comparación de Métricas</h5>
            <div id="radarChart"></div>
          </div>
        </div>
      </div>


      <div class="col-md-6">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Ventas por Categoría</h5>
            <div id="stackedBarChart"></div>
          </div>
        </div>
      </div>


      <!-- Sección para el gráfico de donas -->
      <div class="col-md-6">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Productos Mas Vendidos</h5>
            <div id="donutChart"></div>
          </div>
        </div>
      </div>



    </div>
  </div>


</div>

<!-- Bootstrap JS y Popper.js CDN -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>

<!-- Font Awesome JS CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/js/all.min.js"></script>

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
    $('#supervision').DataTable();
  });

</script>

<script>
  var mesesCompletos = @json($mesesCompletos);
  const pedidosxmes = Object.values(mesesCompletos);
  // Datos de ejemplo para el gráfico
  var options = {
    chart: {
      type: 'bar'
      , height: 350
      , toolbar: {
        show: false
      , }
    , }
    , plotOptions: {
      bar: {
        horizontal: false
        , columnWidth: '55%'
        , endingShape: 'rounded'
      }
    , }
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
      categories: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'oct', 'Nov', 'Dic']
    , }
    , yaxis: {
      title: {
        text: 'Ventas'
      }
    }
    , fill: {
      opacity: 1
    }
    , tooltip: {
      y: {
        formatter: function(val) {
          return " " + val + " unidad";
        }
      }
    }
  };

  var chart = new ApexCharts(document.querySelector("#apexchart"), options);

  chart.render();

</script>

<script>
  var ingresoxmes = @json($ingresoxmes);
  const ingreso = Object.values(ingresoxmes);

  var lineOptions = {
    chart: {
      height: 350
      , type: 'line'
    , }
    , series: [{
      name: "Ventas"
      , data: ingreso
    }]
    , xaxis: {
      categories: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'oct', 'nov', 'dic']
    }
  };

  var lineChart = new ApexCharts(document.querySelector("#lineChart"), lineOptions);
  lineChart.render();

</script>

<script>
  console.log($pagina)

  var topProductosJSON = @json($pagina);

  var nombresProductos = [];
  var cantidadesProductos = [];

  for (var i = 0; i < topProductosJSON.length; i++) {
    nombresProductos.push(topProductosJSON[i].nombre);
    cantidadesProductos.push(topProductosJSON[i].cantidad);
  }

  var donutOptions = {
    chart: {
      height: 350
      , type: 'donut'
    , }
    , series: cantidadesProductos
    , labels: nombresProductos
    , colors: ['#FF4560', '#008FFB', '#00E396', '#FEB019', '#775DD0', '#4CAF50', '#FFC107', '#9C27B0']
  , };

  var donutChart = new ApexCharts(document.querySelector("#donutChart"), donutOptions);
  donutChart.render();

</script>


<script>
  var stackedBarOptions = {
    chart: {
      height: 350
      , type: 'bar'
      , stacked: true
    , }
    , plotOptions: {
      bar: {
        horizontal: true
      , }
    , }
    , series: [{
      name: 'Ventas'
      , data: [30, 40, 35, 50, 49]
    , }, {
      name: 'Devoluciones'
      , data: [-5, -10, -15, -20, -15]
    , }]
    , xaxis: {
      categories: ['Producto A', 'Producto B', 'Producto C', 'Producto D', 'Producto E']
    , }
    , colors: ['#008FFB', '#FF4560']
  , };

  var stackedBarChart = new ApexCharts(document.querySelector("#stackedBarChart"), stackedBarOptions);
  stackedBarChart.render();

</script>

<script>
  var radarOptions = {
    chart: {
      height: 350
      , type: 'radar'
    , }
    , series: [{
      name: 'Métricas'
      , data: [80, 50, 30, 40, 60]
    , }]
    , labels: ['Visitantes', 'Conversiones', 'Ingresos', 'Retención', 'Satisfacción']
  , };

  var radarChart = new ApexCharts(document.querySelector("#radarChart"), radarOptions);
  radarChart.render();

</script>





@stop
