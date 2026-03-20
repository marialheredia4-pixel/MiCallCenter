<!DOCTYPE html>
<html lang="es" class="h-100">
<head>
    <meta charset="UTF-8">
    <title>Prisma | Panel Supervisor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="{{ asset('css/style_panel_supervisor.css') }}">
</head>
<body class="bg-main d-flex flex-column h-100">

    <div class="bg-glow"></div>

    <nav class="navbar navbar-expand-lg navbar-dark bg-glass mb-4 border-bottom border-secondary">
        <div class="container">
            <span class="navbar-brand fw-bold text-green-mint">PRISMA <span class="text-white small fw-light">| PANEL SUPERVISOR</span></span>
            <div class="d-flex align-items-center">
                <div class="btn-group me-3">
                    <button onclick="switchTab('gestion')" id="btnTabGestion" class="btn btn-sm btn-green-mint">CONTROL OPERATIVO</button>
                    <button onclick="switchTab('analisis')" id="btnTabAnalisis" class="btn btn-sm btn-outline-green-mint">ANÁLISIS Y EVALUACIÓN</button>
                </div>
                <a href="{{ route('ir.seleccion') }}" class="btn btn-outline-danger btn-sm rounded-pill">
                    <i class="bi bi-box-arrow-right me-1"></i> Cerrar Sesión
                </a>
            </div>
        </div>
    </nav>

    <main class="container pb-5 flex-grow-1">
        
        <div id="section-gestion" class="row g-4">
            <div class="col-md-8">
                <div class="card card-custom h-100 bg-glass text-white border-green-pro">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold m-0 text-uppercase small text-green-mint">
                                <i class="bi bi-person-badge me-2"></i>Gestión de Agentes en Tiempo Real
                            </h5>
                            <button class="btn btn-sm btn-outline-green-mint">+ Agregar Agente</button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-dark table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Agente / Correo</th>
                                        <th>Estado</th>
                                        <th>Turno</th>
                                        <th>Nivel</th>
                                        <th>Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>María González</strong><br><small class="text-white-50">maria@prisma.com</small></td>
                                        <td>
                                            <select class="form-select form-select-sm bg-dark text-white border-secondary small">
                                                <option selected>Disponible</option>
                                                <option>En Pausa</option>
                                                <option>En Llamada</option>
                                            </select>
                                        </td>
                                        <td>Mañana</td>
                                        <td><span class="badge bg-green-mint text-dark">Excelente</span></td>
                                        <td>
                                            <button class="btn btn-link text-green-mint p-0 me-2"><i class="bi bi-pencil-square"></i></button>
                                            <button class="btn btn-link text-danger p-0"><i class="bi bi-trash"></i></button>
                                        </td>
                                    </tr>
                                    </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-custom bg-glass text-white border-secondary h-100">
                    <div class="card-body p-4">
                        <h6 class="text-green-mint fw-bold mb-3 text-uppercase small">Registrar Observación</h6>
                        
                        <label class="form-label small text-white-50">Empleado Seleccionado</label>
                        <select class="form-select bg-dark text-white border-secondary mb-3">
                            <option>María González</option>
                            <option>Carlos Martínez</option>
                        </select>

                        <label class="form-label small text-white-50">Observaciones sobre el desempeño</label>
                        <textarea class="form-control bg-dark text-white border-secondary mb-3" rows="10" placeholder="Escriba aquí los detalles observados..."></textarea>
                        
                        <button class="btn btn-green-mint w-100 fw-bold py-3">GUARDAR OBSERVACIÓN</button>
                    </div>
                </div>
            </div>
        </div>

        <div id="section-analisis" class="row g-4 d-none">
            
            <div class="col-md-3">
                <div class="card card-custom bg-glass text-white border-green-pro text-center p-3">
                    <small class="text-white-50 text-uppercase">Promedio Global</small>
                    <h2 class="text-green-mint fw-bold mb-0">86</h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-custom bg-glass text-white border-secondary text-center p-3">
                    <small class="text-white-50 text-uppercase">Atenciones Totales</small>
                    <h2 class="text-white fw-bold mb-0">347</h2>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card card-custom bg-glass text-white border-secondary p-3">
                    <h6 class="small text-white-50 mb-2">Comparativa Desempeño vs Objetivo</h6>
                    <canvas id="chartAnalisis" height="80"></canvas>
                </div>
            </div>

            <div class="col-md-7">
                <div class="card card-custom bg-glass text-white border-green-pro p-4">
                    <h5 class="text-green-mint fw-bold mb-4">A. Evaluación Operativa del Periodo</h5>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small text-white-50">Agente a Evaluar</label>
                            <select class="form-select bg-dark text-white border-secondary">
                                <option>María González (P:85 | A:24)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-white-50">Nivel de Desempeño</label>
                            <select class="form-select bg-dark text-white border-secondary">
                                <option>Excelente (90-100)</option>
                                <option selected>Bueno (80-89)</option>
                                <option>Regular (70-79)</option>
                            </select>
                        </div>
                    </div>

                    <label class="form-label small text-white-50">Observaciones Cualitativas</label>
                    <textarea class="form-control bg-dark text-white border-secondary mb-4" rows="5" placeholder="Redacte el análisis cualitativo del agente..."></textarea>
                    
                    <button class="btn btn-green-mint w-100 fw-bold">REGISTRAR EVALUACIÓN DEL PERIODO</button>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card card-custom bg-glass text-white border-warning-neon h-100 p-4">
                    <h5 class="text-warning-neon fw-bold mb-4"><i class="bi bi-lightbulb me-2"></i>Conclusiones Finales</h5>
                    <p class="small text-white-50">Redacte el análisis ejecutivo del periodo actual para el reporte gerencial.</p>
                    <textarea class="form-control bg-dark text-white border-secondary mb-4" rows="8" placeholder="Escriba las conclusiones y planes de acción..."></textarea>
                    <button class="btn btn-warning-neon w-100 fw-bold text-dark">GUARDAR ANÁLISIS FINAL</button>
                </div>
            </div>
        </div>

    </main>

    <footer class="footer py-4 bg-glass border-top border-secondary text-center mt-auto">
        <div class="container">
            <span class="text-white fw-bold">PRISMA GLOBAL SERVICES © 2026 | Centro de Supervisión Profesional</span>
        </div>
    </footer>

    <script src="{{ asset('js/script_panel_supervisor.js') }}"></script>
</body>
</html>