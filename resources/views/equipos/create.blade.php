@extends('layouts.app')
@section('content')


<!-- formulario para agregar nueva liga -->

    <div class="container py-4">
        <h1>Formulario Nuevo Equipo</h1>
        <form action="/equipo" method="POST">
            @csrf

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" class="form-control" id="nombre" name="nombre" required>
            </div>
            <div class="mb-3">
                <label for="ciudad" class="form-label">Entrenador</label>
                <input type="text" class="form-control" id="entrenador" name="entrenador" required>
            </div>
            <div class="mb-3">
                <label for="ciudad" class="form-label">Estadio</label>
                <input type="text" class="form-control" id="estadio" name="estadio" required>
            </div>
            <div class="mb-3">
                <label for="ciudad" class="form-label">Ciudad</label>
                <input type="text" class="form-control" id="ciudad" name="ciudad" required>
            </div>
            <div class="mb-3">
                <label for="liga_id" class="form-label">Liga</label>
                <select class="form-select" id="liga_id" name="liga_id" required>
                    <option value="" disabled selected>Selecciona una liga</option>
                    @foreach ($ligas as $liga)
                        <option value="{{ $liga->id }}">{{ $liga->nombre }}</option>
                    @endforeach
                </select> 
            </div>
            <div class="mb-3">
                <label for="anio_fundacion" class="form-label">Año de Fundación</label>
                <input type="number" class="form-control" id="anio_fundacion" name="anio_fundacion" required>
            </div>     
            
            <button type="submit" class="btn btn-primary">Crear Equipo</button>
        </form>
    </div>
@endsection
