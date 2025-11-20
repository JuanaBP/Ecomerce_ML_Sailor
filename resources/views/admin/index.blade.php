@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
@extends('componentes.headadmin')
@extends('componentes.headeradmin')
@include('componentes.chatadmin')
@stop

@section('content')
<div id="contenedorPrincipal">
  <div class="container mx-auto p-4">

    {{-- KPIs --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8" id="kpiContainer">
      <div class="p-4 rounded-lg shadow-md bg-blue-500 dark:bg-blue-700 text-white">
        <h2 class="text-lg font-bold">Pedidos</h2>
        <p class="text-3xl" id="total_pedidos">--</p>
      </div>
      <div class="p-4 rounded-lg shadow-md bg-green-500 dark:bg-green-700 text-white">
        <h2 class="text-lg font-bold">Productos</h2>
        <p class="text-3xl" id="total_productos">--</p>
      </div>
      <div class="p-4 rounded-lg shadow-md bg-yellow-500 dark:bg-yellow-700 text-white">
        <h2 class="text-lg font-bold">Ventas Totales</h2>
        <p class="text-3xl" id="total_ventas">--</p>
      </div>
      <div class="p-4 rounded-lg shadow-md bg-purple-500 dark:bg-purple-700 text-white">
        <h2 class="text-lg font-bold">Ticket Promedio</h2>
        <p class="text-3xl" id="ticket_promedio">--</p>
      </div>
      <div class="p-4 rounded-lg shadow-md bg-red-500 dark:bg-red-700 text-white">
        <h2 class="text-lg font-bold">Producto Más Vendido</h2>
        <p class="text-3xl" id="producto_top">--</p>
      </div>
    </div>

    {{-- Estadísticas generales --}}
    <div class="grid md:grid-cols-4 gap-4 text-white mb-8">
      <div class="p-4 bg-indigo-500 rounded shadow">
        <h3 class="font-bold">Tendencia</h3>
        <p id="estadistica_tendencia">--</p>
      </div>
      <div class="p-4 bg-indigo-500 rounded shadow">
        <h3 class="font-bold">Crecimiento</h3>
        <p id="estadistica_crecimiento">--</p>
      </div>
      <div class="p-4 bg-indigo-500 rounded shadow">
        <h3 class="font-bold">Mediana de ventas</h3>
        <p id="estadistica_mediana">--</p>
      </div>
      <div class="p-4 bg-teal-600 rounded shadow">
        <h3 class="font-bold">Predicción Consenso</h3>
        <p id="prediccion_consenso">--</p>
      </div>
    </div>

    {{-- Gráfico --}}
    <div class="mb-8 bg-white dark:bg-gray-800 p-4 rounded shadow">
      <canvas id="ventasChart"></canvas>
    </div>

    {{-- Modelos Predictivos --}}
    <div class="grid md:grid-cols-2 gap-4 mb-8" id="modelosContainer"></div>

    {{-- Footer --}}
    <footer class="bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-300 py-10">
      <div class="container mx-auto px-6">
        <div class="flex flex-col md:flex-row justify-between items-center space-y-6 md:space-y-0">
          <div class="text-center md:text-left">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Bienvenido</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-2">Gracias por visitarnos, contáctanos para más información.</p>
          </div>
          <div class="text-center">
            <p class="text-xl text-blue-500 dark:text-blue-400 font-semibold">Contáctanos</p>
            <div class="mt-2 space-y-2">
              <p>📍 Froilan Cecilio 40, Santa Cruz de la Sierra</p>
              <p>✉️ sailormoonscz@gmail.com</p>
              <p>📞 Ayuda en línea:</p>
              <a href="https://wa.me/59167754388" target="_blank" class="text-green-500 dark:text-green-400 font-semibold flex items-center justify-center space-x-2">
                <i class="fab fa-whatsapp text-2xl"></i>
                <span>+591 78416172</span>
              </a>
            </div>
          </div>
        </div>
        <hr class="border-gray-300 dark:border-gray-700 my-6" />
        <div class="text-center text-gray-600 dark:text-gray-400 text-sm">
          © 2025 SAILOR MOON SCZ. Todos los derechos reservados.
        </div>
      </div>
    </footer>
  </div>
</div>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', async () => {
    try {
      const res = await fetch('http://192.168.100.7:5000/api/dashboard/data');
      const data = await res.json();

      // KPIs
      document.getElementById('total_pedidos').textContent = data.total_pedidos;
      document.getElementById('total_productos').textContent = data.total_productos;
      document.getElementById('total_ventas').textContent = data.total_ventas.toFixed(2);
      document.getElementById('ticket_promedio').textContent = data.ticket_promedio.toFixed(2);
      document.getElementById('producto_top').textContent = `ID ${data.producto_top_id} (${data.producto_top_cantidad} uds)`;

      // Estadísticas
      const iconoTendencia = {
        "estable": "🔁",
        "positiva": "📈",
        "negativa": "📉"
      }[data.estadisticas.tendencia] || "";
      document.getElementById('estadistica_tendencia').textContent = `${iconoTendencia} ${data.estadisticas.tendencia}`;
      document.getElementById('estadistica_crecimiento').textContent = `${data.estadisticas.crecimiento}%`;
      document.getElementById('estadistica_mediana').textContent = data.estadisticas.mediana.toFixed(2);
      document.getElementById('prediccion_consenso').textContent = data.prediccion_consenso;

      // Gráfico
      const labels = data.ventas_mes.map(v => v[0]);
      const values = data.ventas_mes.map(v => v[1]);
      new Chart(document.getElementById('ventasChart'), {
        type: 'bar',
        data: {
          labels,
          datasets: [{
            label: 'Ventas por mes',
            data: values,
            backgroundColor: '#3b82f6',
            borderRadius: 6
          }]
        },
        options: {
          responsive: true,
          plugins: {
            legend: { labels: { color: '#fff' } }
          },
          scales: {
            x: { ticks: { color: '#fff' } },
            y: { beginAtZero: true, ticks: { color: '#fff' } }
          }
        }
      });

      // Modelos
      const modelos = data.model_descriptions;
      const predicciones = data.predicciones;
      const container = document.getElementById('modelosContainer');
      Object.entries(modelos).forEach(([modelo, desc]) => {
        const card = document.createElement('div');
        card.className = 'p-4 rounded bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white shadow';
        const errorMsg = predicciones[modelo]?.error
          ? `<p class="text-red-500 mt-2"><strong>Error:</strong> ${predicciones[modelo].error}</p>`
          : '';
        const predValue = predicciones[modelo]?.prediction || 0;
        card.innerHTML = `
          <h3 class="text-xl font-bold mb-2">${modelo}</h3>
          <p><strong>Descripción:</strong> ${desc.description}</p>
          <p><strong>Ventajas:</strong> ${desc.strengths}</p>
          <p><strong>Desventajas:</strong> ${desc.weaknesses}</p>
          <p><strong>Predicción:</strong> ${predValue}</p>
          ${errorMsg}
        `;
        container.appendChild(card);
      });

    } catch (error) {
      console.error('Error al cargar datos del dashboard:', error);
    }
  });
</script>
@stop
