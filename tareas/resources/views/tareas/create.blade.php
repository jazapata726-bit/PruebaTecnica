@extends('tareas.layouts.app')

@section('titulo', 'Nueva tarea · Mis Tareas')

@section('contenido')
    @include('tareas._form', ['tarea' => null])
@endsection
