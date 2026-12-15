@extends('tareas.layouts.app')

@section('titulo', 'Editar tarea · Mis Tareas')

@section('contenido')
    @include('tareas._form', ['tarea' => $tarea])
@endsection
