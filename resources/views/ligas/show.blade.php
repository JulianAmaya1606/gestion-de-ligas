@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-5">
    <!-- Header Section -->
    <div class="mb-5">
        <a href="/ligas" class="btn btn-outline-secondary btn-sm mb-4">
            <i class="bi bi-arrow-left"></i> Volver a Ligas
        </a>
    </div>

    <!-- Main Card -->
    <div class="row g-4">

        <div class="col-lg-5">
            <div class="card border-0 overflow-hidden shadow-lg h-100">
                <div class="position-relative">
                    <img width="100%" src="https://a.espncdn.com/combiner/i?img=%2Fi%2Fleaguelogos%2Fsoccer%2F500%2F1543.png" alt="{{ $liga->nombre }}" class="card-img-top" style="object-fit: cover; height: 400px;">
                    <div class="position-absolute top-0 start-0 w-100 h-100 bg-gradient" style="background: linear-gradient(135deg, rgba(0,0,0,0), rgba(0,0,0,0.3));"></div>
                </div>
            </div>
        </div>


        <div class="col-lg-7">
            <div class="card border-0 shadow-lg h-100">
                <div class="card-body p-5">
                    
                    <h1 class="display-5 fw-bold mb-4 text-primary">{{ $liga->nombre }}</h1>

                    
                    <div class="row g-4 mb-5">
                        
                        <div class="col-md-6">
                            <div class="bg-light rounded-3 p-4 h-100">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-geo-alt-fill text-primary fs-5 me-3"></i>
                                    <span class="text-muted small fw-semibold">PAÍS</span>
                                </div>
                                <p class="fs-5 fw-bold mb-0">{{ $liga->pais }}</p>
                            </div>
                        </div>

                        
                        <div class="col-md-6">
                            <div class="bg-light rounded-3 p-4 h-100">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bi bi-calendar-event-fill text-primary fs-5 me-3"></i>
                                    <span class="text-muted small fw-semibold">TEMPORADA</span>
                                </div>
                                <p class="fs-5 fw-bold mb-0">{{ $liga->temporada }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Descripción -->
                    <div class="mb-5 bg-light rounded-3 ">
                        <h5 class="text-primary fw-bold mb-3">
                            <i class="bi bi-file-text me-2"></i>Descripción
                        </h5>
                        <p class="text-muted lh-lg">{{ $liga->descripcion }}</p>
                    </div>


                </div>
            </div>
        </div>
    </div>


</div>

<style>
    .transition-transform:hover {
        transform: translateY(-8px);
        box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.15) !important;
    }

    .display-5, .display-6 {
        letter-spacing: -0.5px;
    }

    .bg-gradient {
        background: linear-gradient(135deg, rgba(13, 110, 253, 0.1), rgba(13, 110, 253, 0.05));
    }

    .rounded-3 {
        transition: all 0.3s ease;
    }

    .rounded-3:hover {
        background-color: #fff !important;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }
</style>

@endsection