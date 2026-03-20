<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prisma Global - Tech Edition</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/style_seleccion.css') }}">
    <script src="{{ asset('js/script_seleccion.js') }}" defer></script>
</head>
<body>
    <div class="bg-glow"></div>


    <div class="container text-center vh-100 d-flex flex-column justify-content-center">
        
        <div class="mb-5 animate-header">
            <h1 class="main-title">PRISMA GLOBAL</h1>
            <h2 class="sub-title">SERVICES</h2>
            <div class="linea-neon mx-auto"></div>
            <p class="tech-text mt-3">SISTEMA DINÁMICO DE EVALUACIÓN ANALÍTICA</p>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <a href="{{ route('ir.login_cliente') }}" class="text-decoration-none">
                    <div class="card h-100 custom-card card-cliente">
                        <div class="card-body p-4">
                            <div class="icon-box neon-green mb-3">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <h3 class="fw-bold text-white">Cliente</h3>
                            <p class="text-info-low">Solicitud de Atención Inmediata</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ route('ir.login_empleado') }}" class="text-decoration-none">
                    <div class="card h-100 custom-card card-empleado">
                        <div class="card-body p-4">
                            <div class="icon-box neon-blue mb-3">
                                <i class="bi bi-headset"></i>
                            </div>
                            <h3 class="fw-bold text-white">Empleado</h3>
                            <p class="text-info-low">Gestión de Perfil Operativo</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ route('ir.login_supervisor') }}" class="text-decoration-none">
                    <div class="card h-100 custom-card card-supervisor">
                        <div class="card-body p-4">
                            <div class="icon-box neon-purple mb-3">
                                <i class="bi bi-shield-lock-fill"></i>
                            </div>
                            <h3 class="fw-bold text-white">Supervisor</h3>
                            <p class="text-info-low">Control y Análisis Estadístico</p>
                        </div> 
                    </div>
                </a>
            </div>
        </div>
    </div>
</body>
</html>