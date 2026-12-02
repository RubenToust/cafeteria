@extends('master')
@section('pestaña')
  <title>Inicio</title>
  @stop

  @section('titulo')
  <div class="row">
    <h1 class="col-8 align-self-start">Bienvenidos</h1>
</div>
 @stop

 @section('contenido')
  <img src="{{ asset('img/cafeteria.jpg') }}" alt="" />
  @stop