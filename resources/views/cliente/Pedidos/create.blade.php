@extends('layouts.cliente')

@section('title', 'Detalles de Pedido')

@section('content_header')
<h1 class="text-center text-2xl font-semibold text-gray-800 dark:text-gray-100">Registrar Pedido</h1>
@stop

@section('content')
<div class="mx-auto max-w-lg px-4 py-6">
  <div class="bg-white dark:bg-gray-800 shadow-lg rounded-2xl overflow-hidden">
    <div class="bg-gradient-to-r from-red-500 to-red-700 text-white text-center py-4">
      <h4 class="text-lg font-semibold">Datos de mi pedido</h4>
    </div>

    <div class="p-6 space-y-6">
      {!! Form::open(['route' => 'cliente.pedidos.store', 'autocomplete' => 'off', 'class' => 'space-y-6']) !!}

      <!-- Cliente -->
      <div>
        <label for="cliente_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Cliente:</label>
        <input type="text" name="cliente_id" id="cliente_id" value="{{ $clientes->id }}" readonly required class="w-full mt-2 px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:ring-2 focus:ring-red-500">
        @error('cliente_id') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
      </div>

      


      <!-- Dirección -->
      <div>
        <label for="direccion" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Dirección:</label>
        {!! Form::text('direccion', null, ['class' => 'w-full mt-2 px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:ring-2 focus:ring-red-500', 'placeholder' => 'Ingrese la dirección', 'required']) !!}
        @error('direccion') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
      </div>


      <!-- Dirección con Google Maps -->

      <div>
        <label for="direccion" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Dirección:</label>
        <input type="text" id="direccion" name="direccion" placeholder="Ingrese la dirección" required class="w-full mt-2 px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:ring-2 focus:ring-red-500">
        <button type="button" onclick="getLocation()" class="mt-2 w-full bg-blue-500 text-white py-2 rounded-lg">Usar mi ubicación</button>
        <div id="map" class="mt-4 h-64 rounded-lg border border-gray-300"></div>
        @error('direccion') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
      </div>

      <!-- Tipo de Entrega & Tipo de Pago -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label for="tipoEnvio_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tipo de Entrega:</label>
          <select name="tipoEnvio_id" id="tipoEnvio_id" required class="w-full mt-2 px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:ring-2 focus:ring-red-500">
            <option value="">-- Escoja la entrega --</option>
            @foreach ($tipoenvios as $envio)
            <option value="{{ $envio['id'] }}">{{ $envio['nombre'] }}</option>
            @endforeach
          </select>
          @error('tipoEnvio_id') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
        </div>

        <div>
          <label for="tipoPago_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tipo de Pago:</label>
          <select name="tipoPago_id" id="tipoPago_id" required class="w-full mt-2 px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:ring-2 focus:ring-red-500">
            <option value="">-- Escoja el Pago --</option>
            @foreach ($tipopagos as $pago)
            <option value="{{ $pago['id'] }}">{{ $pago['nombre'] }}</option>
            @endforeach
          </select>
          @error('tipoPago_id') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
        </div>
      </div>

      <!-- Botón de Registro -->
      <div class="text-center">
        <button type="submit" class="w-full bg-gradient-to-r from-red-500 to-red-700 text-white py-3 rounded-lg font-semibold text-lg transition-transform transform hover:scale-105 hover:shadow-lg">
          Registrar Pedido
        </button>
      </div>

      {!! Form::close() !!}
    </div>
  </div>
</div>

@stop

@section('css')
<style>
  #map {
    width: 100%;
    height: 300px;
  }

</style>
@stop

@section('js')
<script>
  let map;
  let marker;
  let autocomplete;

  function initMap() {
    // Inicializar mapa
    map = new google.maps.Map(document.getElementById("map"), {
      center: {
        lat: -17.7833
        , lng: -63.1821
      }, // Punto inicial (Santa Cruz, Bolivia)
      zoom: 15
    });

    // Inicializar marcador
    marker = new google.maps.Marker({
      position: {
        lat: -17.7833
        , lng: -63.1821
      }
      , map: map
      , draggable: true
    });

    // Evento al mover el marcador
    google.maps.event.addListener(marker, 'dragend', function() {
      updateAddress(marker.getPosition());
    });

    // Autocompletar dirección
    autocomplete = new google.maps.places.Autocomplete(document.getElementById("direccion"));
    autocomplete.addListener("place_changed", function() {
      let place = autocomplete.getPlace();
      if (!place.geometry) return;

      map.setCenter(place.geometry.location);
      marker.setPosition(place.geometry.location);
    });
  }

  function getLocation() {
    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(function(position) {
        let lat = position.coords.latitude;
        let lng = position.coords.longitude;
        let location = new google.maps.LatLng(lat, lng);

        map.setCenter(location);
        marker.setPosition(location);
        updateAddress(location);
      }, function() {
        alert("No se pudo obtener la ubicación.");
      });
    } else {
      alert("Tu navegador no soporta geolocalización.");
    }
  }

  function updateAddress(location) {
    let geocoder = new google.maps.Geocoder();
    geocoder.geocode({
      location: location
    }, function(results, status) {
      if (status === "OK" && results[0]) {
        document.getElementById("direccion").value = results[0].formatted_address;
      }
    });
  }

</script>

<!-- Google Maps API -->
<script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDoXPpQqlLk-R1-HEi-PpFLkSUoEhzGDY4&libraries=places&callback=initMap"></script>

@stop
