<!-- formulario de edicion de la liga -->
@extends('layouts.app') 
@section('content')
<div class="container py-4">
    <h1>Editar Equipo</h1>
    <form action="/equipos/{{$equipo->id}}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre" value="{{$equipo->nombre}}" required>
        </div>
        <div class="mb-3">
            <label for="entrenador" class="form-label">Entrenador</label>
            <input type="text" class="form-control" id="entrenador" name="entrenador" value="{{$equipo->entrenador}}" required>
        </div>
        <div class="mb-3">
            <label for="estadio" class="form-label">Estadio</label>
            <input type="text" class="form-control" id="estadio" name="estadio" value="{{$equipo->estadio}}" required>
        </div>
        <div class="mb-3">
            <label for="ciudad" class="form-label">Ciudad</label>
            <input type="text" class="form-control" id="ciudad" name="ciudad" value="{{$equipo->ciudad}}" required>
        </div>
        <div class="mb-3">
            <label for="liga_id" class="form-label">Liga</label>
            <select class="form-select" id="liga_id" name="liga_id" required>
                <option value="" disabled>Selecciona una liga</option>
                @foreach ($ligas as $liga)
                    <option value="{{ $liga->id }}" {{ $equipo->liga_id == $liga->id ? 'selected' : '' }}>{{ $liga->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="anio_fundacion" class="form-label">Año de Fundación</label>
            <input type="number" class="form-control" id="anio_fundacion" name="anio_fundacion" value="{{$equipo->anio_fundacion}}" required>
        </div>    
        <button type="submit" class="btn btn-primary">Actualizar Equipo</button>
    </form>
</div>
@endsection    
