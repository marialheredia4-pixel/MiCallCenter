<!DOCTYPE html>
<html lang="es" class="h-100">
<head>
    <meta charset="UTF-8">
    <title>Prisma | Panel Cliente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/style_dashboard_cliente.css') }}">
</head>
<body class="bg-main d-flex flex-column h-100">

    <div class="bg-glow"></div>

    <nav class="navbar navbar-expand-lg navbar-dark bg-glass mb-4 border-bottom border-secondary">
        <div class="container">
            <span class="navbar-brand fw-bold text-cyan">PRISMA <span class="text-white small fw-light">| Panel Cliente</span></span>
            <div class="d-flex align-items-center">
                <span class="me-3 text-light">Bienvenido, <strong class="text-cyan">Juan Pérez</strong></span>
                <a href="{{ route('ir.seleccion') }}" class="btn btn-outline-danger btn-sm rounded-pill">
                    <i class="bi bi-box-arrow-right me-1"></i> Cerrar Sesión
                </a>
            </div>
        </div>
    </nav>

    <main class="container pb-5 flex-grow-1">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card card-custom h-100 bg-glass text-white border-cyan-pro">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-4">
                            <div class="icon-circle bg-cyan-pro text-dark me-3 shadow-cyan">
                                <i class="bi bi-telephone-plus"></i>
                            </div>
                            <h4 class="mb-0 fw-bold">Solicitar Llamada</h4>
                        </div>
                        
                        <label class="form-label text-cyan small fw-bold mt-2">MOTIVO DE LA LLAMADA</label>
                        <textarea id="motivoLlamada" class="form-control bg-dark text-white border-secondary mb-3" rows="4" placeholder="Describe el motivo de tu consulta..."></textarea>
                        
                        <button id="btnEnviar" class="btn btn-cyan-pro w-100 fw-bold py-3 mb-2 text-uppercase">
                            <i class="bi bi-send me-2"></i>Enviar Solicitud
                        </button>
                        
                        <button id="btnSimular" class="btn btn-outline-info w-100 fw-bold py-3 d-none">
                            <span class="spinner-grow spinner-grow-sm me-2"></span>Llamada en Curso...
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card card-custom h-100 bg-glass text-white border-warning-neon">
                    <div class="card-body text-center d-flex flex-column justify-content-center p-4" id="seccionEvaluar">
                        <div class="icon-circle bg-warning-neon text-white mx-auto mb-3 shadow-warning">
                            <i class="bi bi-star-fill"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Evaluar Servicio</h4>
                        
                        <div id="statusEvaluar">
                            <i class="bi bi-telephone-x fs-1 text-muted d-block mb-3 opacity-50"></i>
                            <p class="text-white small">Debe completar una llamada para habilitar el sistema de evaluación.</p>
                        </div>

                        <div id="btnEvaluarContainer" class="d-none">
                            <div class="alert alert-glass-success py-2 small mb-4 border-success text-white">
                                <i class="bi bi-check-circle me-2"></i>Llamada finalizada con éxito
                            </div>
                            <a href="{{ route('ir.formulario_evaluacion') }}" class="btn btn-warning-neon w-100 fw-bold py-3 text-dark">
                                INICIAR EVALUACIÓN ANALÍTICA
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 mt-4">
                <h5 class="fw-bold text-white mb-3 text-uppercase small">
                    <i class="bi bi-clock-history me-2 text-cyan"></i>Historial de Atenciones
                </h5>
                <div class="table-responsive bg-glass border border-secondary rounded-4 p-3">
                    <table class="table table-dark table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="text-white">ID</th>
                                <th class="text-white">Fecha</th>
                                <th class="text-white">Agente</th>
                                <th class="text-white">Motivo</th>
                                <th class="text-white">Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-bold text-cyan">#ATN-001</td>
                                <td class="text-white">2026-03-12</td>
                                <td class="text-white">María González</td>
                                <td class="text-white">Consulta de facturación</td>
                                <td><span class="badge rounded-pill bg-warning text-dark px-3">Pendiente Evaluación</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer py-4 bg-glass border-top border-secondary text-center mt-auto">
        <div class="container">
            <span class="text-white fw-bold">PRISMA GLOBAL SERVICES © 2026 Todos los derechos reservados</span>
        </div>
    </footer>

    <script src="{{ asset('js/script_dashboard_cliente.js') }}"></script>
</body>
</html>