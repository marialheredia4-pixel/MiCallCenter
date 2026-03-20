<!DOCTYPE html>
<html lang="es" class="h-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prisma | Panel Empleado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/style_panel_empleado.css') }}">
</head>
<body class="bg-main d-flex flex-column h-100">

<div class="bg-glow"></div>

<nav class="navbar navbar-dark bg-glass mb-4 border-bottom border-secondary">
    <div class="container-fluid px-4 d-flex justify-content-between align-items-center">
        <span class="navbar-brand fw-bold text-lavender m-0">
            PRISMA <span class="text-white small fw-light">| PANEL EMPLEADO</span>
        </span>
        <div class="d-flex align-items-center">
            <span class="text-white me-3 small">Agente: <strong id="nombre-agente-header" class="text-lavender">María González</strong></span>
            <a href="{{ route('ir.seleccion') }}" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                <i class="bi bi-box-arrow-left me-1"></i> Cerrar Sesión
            </a>
        </div>
    </div>
</nav>

<main class="container pb-5 flex-grow-1">
    <div class="row g-3 mb-4 text-center">
        <div class="col-md-3">
            <div class="card-stat bg-glass border-lavender p-3 rounded-4 shadow-lavender">
                <i class="bi bi-person-badge text-lavender fs-3 mb-1 d-block"></i>
                <span class="d-block text-white small opacity-75">Mi Estado</span>
                <h4 class="fw-bold mb-0 text-white">Disponible</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stat bg-glass border-secondary p-3 rounded-4">
                <i class="bi bi-clock-history text-white fs-3 mb-1 d-block"></i>
                <span class="d-block text-white small opacity-75">Turno Actual</span>
                <h4 class="fw-bold mb-0 text-white">Mañana</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stat bg-glass border-secondary p-3 rounded-4">
                <i class="bi bi-headset text-cyan fs-3 mb-1 d-block"></i>
                <span class="d-block text-white small opacity-75">Atenciones Hoy</span>
                <h4 class="fw-bold mb-0 text-white">24</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stat bg-glass border-warning-neon p-3 rounded-4 shadow-warning">
                <i class="bi bi-trophy-fill text-warning fs-3 mb-1 d-block"></i>
                <span class="d-block text-white small opacity-75">Mi Calificación</span>
                <h4 class="fw-bold mb-0 text-white">4.8 <small class="fs-6 text-white-50">/ 5.0</small></h4>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card-floating card bg-glass p-4 h-100 border-lavender rounded-4 shadow-lavender">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold text-white mb-0">Mis Datos</h5>
                    <button class="btn btn-sm btn-lavender rounded-circle shadow" onclick="editarPerfil()">
                        <i class="bi bi-pencil-fill text-dark"></i>
                    </button>
                </div>
                <div class="mb-4">
                    <label class="text-lavender small fw-bold d-block mb-1">NOMBRE COMPLETO</label>
                    <p class="text-white fw-bold border-bottom border-secondary pb-2 mt-1" id="display-nombre">María González</p>
                </div>
                <div class="mb-4">
                    <label class="text-lavender small fw-bold d-block mb-1">EMAIL CORPORATIVO</label>
                    <p class="text-white fw-bold border-bottom border-secondary pb-2 mt-1 text-truncate" id="display-email">m.gonzalez@prisma.com</p>
                </div>
                <div>
                    <label class="text-lavender small fw-bold d-block mb-1">EXTENSIÓN</label>
                    <p class="text-white fw-bold border-bottom border-secondary pb-2 mt-1" id="display-extension">Ext. 5041</p>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card-floating card bg-glass p-4 h-100 border-secondary rounded-4 shadow-lg">
                <h5 class="fw-bold text-white mb-4">Mi Desempeño Operativo</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="sub-card-neon p-3 rounded-4 border border-secondary bg-dark-glass h-100">
                            <span class="text-white small opacity-75 d-block mb-2">Nivel de Calidad</span>
                            <div class="d-flex align-items-center">
                                <h1 class="fw-black text-lavender me-3 mb-0">A+</h1>
                                <span class="badge bg-lavender text-dark fw-bold px-3 py-2 rounded-pill shadow-sm">EXCELENTE</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="sub-card-neon p-3 rounded-4 border border-secondary bg-dark-glass h-100">
                            <span class="text-white small opacity-75 d-block mb-2">Progreso Mensual</span>
                            <h3 class="fw-bold text-white mb-2">85 <small class="text-white-50 fs-6">/ 100 pts</small></h3>
                            <div class="progress" style="height: 12px; background: rgba(255,255,255,0.1);">
                                <div class="progress-bar bg-lavender" style="width: 85%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card bg-glass p-4 border-secondary rounded-4 shadow">
                <h5 class="fw-bold text-white mb-4">
                    <i class="bi bi-journal-check text-lavender me-2"></i>Evaluaciones Recibidas (Clientes)
                </h5>
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0">
                        <thead class="border-bottom border-secondary">
                            <tr>
                                <th class="text-white py-3">ID TICKET</th>
                                <th class="text-white py-3">FECHA</th>
                                <th class="text-white py-3">CLIENTE</th>
                                <th class="text-white py-3">MOTIVO</th>
                                <th class="text-white py-3 text-center">NOTA</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-lavender fw-bold">#ATN-994</td>
                                <td class="text-white">15/03/2026</td>
                                <td class="text-white">Anónimo</td>
                                <td class="text-white">Consulta General</td>
                                <td class="text-center"><span class="badge bg-warning text-dark px-3 fw-bold">5.0 ★</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<footer class="footer py-4 bg-glass border-top border-secondary text-center mt-auto">
    <div class="container">
        <span class="text-white fw-bold">PRISMA GLOBAL SERVICES © 2026 Todos los derechos reservados</span>
    </div>
</footer>

<script src="{{ asset('js/script_panel_empleado.js') }}"></script>
</body>
</html>