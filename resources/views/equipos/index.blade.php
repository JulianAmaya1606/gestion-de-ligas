@extends('layouts.app')
@section('content')
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

    <div class="container py-4">
        <h1>Listado de Equipos</h1>
        <a href="/equipos/create" class="btn btn-primary my-4">Crear equipo</a>

        <table class="table table-bordered">
            <thead class="table-primary ">
                <tr>
                    <th>Nombre</th>
                    <th>Entrenador</th>
                    <th>Estadio</th>
                    <th>Ciudad</th>
                    <th>Liga</th>
                    <th>Año de Fundacion</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($equipos as $equipo)
                    <tr>
                        <td>{{$equipo->nombre}}</td>
                        <td>{{$equipo->entrenador}}</td>
                        <td>{{$equipo->estadio}}</td>
                        <td>{{$equipo->ciudad}}</td>
                        <td>{{$equipo->liga->nombre ?? 'Sin liga'}}</td>
                        <td>{{$equipo->anio_fundacion}}</td>

                    
                    
                        <td>
                            <div class="btn-group" role="group" aria-label="Acciones equipo">
                                <a class="btn btn-primary" href="/equipos/show/{{$equipo->id}}">Ver</a>
                                <a class="btn btn-warning" href="/equipos/edit/{{$equipo->id}}">Editar</a>
                            </div>
                            <form action="/equipos/{{$equipo->id}}" method="POST" class="d-inline-block ms-2">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

@endsection