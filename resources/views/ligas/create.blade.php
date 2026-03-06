<x-app-layout>
  <!-- HERO -->
  <section class="hero">
    <h1 class="hero-title">
      Crear Nueva Liga
    </h1>
  </section>



<!-- formulario para agregar nueva liga -->

    <div class="container py-4">
        <h1>Formulario Nueva liga</h1>
        <form action="/ligas" method="POST">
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
                <label for="pais" class="form-label">País</label>
                <input type="text" class="form-control" id="pais" name="pais" required>
            </div>
            <div class="mb-3">
                <label for="temporada" class="form-label">Temporada</label>
                <input type="text" class="form-control" id="temporada" name="temporada" required>
            </div>
            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción</label>
                <input type="text" class="form-control" id="descripcion" name="descripcion" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Nueva liga</button>
        </form>
    </div>
</x-app-layout>
