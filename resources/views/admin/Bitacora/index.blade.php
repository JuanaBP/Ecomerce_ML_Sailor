@extends('adminlte::page')
@section('title', 'Bitacora')
@section('content_header')
@extends('componentes.headadmin')
@extends('componentes.headeradmin')
<h1>Bitacora Dinamica:</h1>
@stop
<div id="contenedorPrincipal">
  @section('content')
@if(session('info'))
<div class="alert alert-success">
  <strong> {{session('info')}}</strong>
</div>
@endif
@livewire('bitacora-index')
@stop
@section('css')

@livewireStyles
@stop
@section('js')

@livewireScripts
@stop
