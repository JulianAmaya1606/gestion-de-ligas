@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-5">
    <!-- Header Section -->
    <div class="mb-5">
        <a href="/equipos" class="btn btn-outline-secondary btn-sm mb-4">
            <i class="bi bi-arrow-left"></i> Volver a Equipos
        </a>
    </div>

    <!-- Main Card -->
    <div class="row g-4">

        <div class="col-lg-5">
            <div class="card border-0 overflow-hidden shadow-lg h-100">
                <div class="position-relative" style="padding-top: 100px;">
                    <img width="90%" src="https://a.espncdn.com/combiner/i?img=%2Fi%2Fleaguelogos%2Fsoccer%2F500%2F1543.png" alt="{{ $equipo->nombre }}" class="card-img-top" style=" height: 400px; object-position: center bottom;">
                    <div class="position-absolute top-0 start-0 w-100 h-100 bg-gradient" style="background: linear-gradient(135deg, rgba(0,0,0,0), rgba(0,0,0,0.3));"></div>
                </div>
            </div>
        </div>


        <div class="col-lg-7">
            <div class="card border-0 shadow-lg h-100">
                <div class="card-body p-5">
                    
                    <h1 class="display-5 fw-bold mb-4 text-primary">{{ $equipo->nombre }}</h1>

                    
                    <div class="row g-4 mb-5">
                        
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 border-0 shadow-sm info-card">
                                <div class="card-body text-center p-4">
                                    <i class="bi bi-person-fill text-primary fs-1 mb-3"></i>
                                    <h6 class="text-muted fw-semibold mb-2">ENTRENADOR</h6>
                                    <p class="fs-5 fw-bold mb-0 text-dark">{{ $equipo->entrenador }}</p>
                                </div>
                            </div>
                        </div>

                        
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 border-0 shadow-sm info-card">
                                <div class="card-body text-center p-4">
                                    <i class="bi bi-house-door-fill text-success fs-1 mb-3"></i>
                                    <h6 class="text-muted fw-semibold mb-2">ESTADIO</h6>
                                    <p class="fs-5 fw-bold mb-0 text-dark">{{ $equipo->estadio }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 border-0 shadow-sm info-card">
                                <div class="card-body text-center p-4">
                                    <i class="bi bi-geo-alt-fill text-info fs-1 mb-3"></i>
                                    <h6 class="text-muted fw-semibold mb-2">CIUDAD</h6>
                                    <p class="fs-5 fw-bold mb-0 text-dark">{{ $equipo->ciudad }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 border-0 shadow-sm info-card">
                                <div class="card-body text-center p-4">
                                    <i class="bi bi-trophy-fill text-warning fs-1 mb-3"></i>
                                    <h6 class="text-muted fw-semibold mb-2">LIGA</h6>
                                    <p class="fs-5 fw-bold mb-0 text-dark">{{ $equipo->liga->nombre }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 border-0 shadow-sm info-card">
                                <div class="card-body text-center p-4">
                                    <i class="bi bi-calendar-event-fill text-danger fs-1 mb-3"></i>
                                    <h6 class="text-muted fw-semibold mb-2">AÑO DE FUNDACIÓN</h6>
                                    <p class="fs-5 fw-bold mb-0 text-dark">{{ $equipo->anio_fundacion }}</p>
                                </div>
                            </div>
                        </div>    
                    </div>


                </div>
            </div>
        </div>
    </div>


</div>

<style>
    .info-card {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        transition: all 0.3s ease;
        border-radius: 15px !important;
    }

    .info-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15) !important;
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    }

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

    .card-img-top {
        border-radius: 15px 15px 0 0 !important;
    }

    .card {
        border-radius: 15px !important;
    }
</style>

@endsection