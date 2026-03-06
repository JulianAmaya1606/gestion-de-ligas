<!-- formulario de edicion de la liga -->
@extends('layouts.app') 
@section('content')
<div class="container py-4">
    <h1>Editar Liga</h1>
    <form action="/ligas/{{$liga->id}}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre" value="{{$liga->nombre}}" required>
        </div>
        <div class="mb-3">
            <label for="pais" class="form-label">País</label>
            <input type="text" class="form-control" id="pais" name="pais" value="{{$liga->pais}}" required>
        </div>
        <div class="mb-3">
            <label for="temporada" class="form-label">Temporada</label>
            <input type="text" class="form-control" id="temporada" name="temporada" value="{{$liga->temporada}}" required>
        </div>
        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required>{{$liga->descripcion}}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Actualizar Liga</button>
    </form>
</div>
@endsection    
