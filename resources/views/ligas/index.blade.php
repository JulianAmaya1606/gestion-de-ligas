
<x-app-layout>
  <!-- HERO -->
  <section class="hero">
    <h1 class="hero-title">
      Ligas
    </h1>
  </section>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

    <div class="container py-4">
        <h1>Listado de Ligas</h1>
        <a href="/ligas/create" class="btn btn-primary my-4">Crear Liga</a>

        <table class="table table-bordered">
            <thead class="table-primary ">
                <tr>
                    <th>Nombre</th>
                    <th>Pais</th>
                    <th>Temporada</th>
                    <th>Descripcion</th>
                    <th>estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($ligas as $liga)
                    <tr>
                        <td>{{$liga->nombre}}</td>
                        <td>{{$liga->pais}}</td>
                        <td>{{$liga->temporada}}</td>
                        <td>{{$liga->descripcion}}</td>
                        <td>{{$liga->estado}}</td>
                        
                        
                    
                    
                        <td>
                            <div class="btn-group" role="group" aria-label="Acciones liga">
                                <a class="btn btn-primary" href="/ligas/show/{{$liga->id}}">Ver</a>
                                <a class="btn btn-warning" href="/ligas/edit/{{$liga->id}}">Editar</a>
                            </div>
                            <form action="/ligas/{{$liga->id}}" method="POST" class="d-inline-block ms-2">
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
</x-app-layout>
