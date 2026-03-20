<!DOCTYPE html>
<html lang="es" class="h-100">
<head>
    <meta charset="UTF-8">
    <title>Prisma | Evaluación de Servicio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/style_evaluacion.css') }}">
</head>
<body class="bg-main d-flex flex-column h-100">

    <div class="bg-glow"></div>

    <nav class="navbar navbar-dark bg-glass mb-4 border-bottom border-secondary">
        <div class="container-fluid px-4">
            <span class="navbar-brand fw-bold text-cyan m-0">
                PRISMA <span class="text-white small fw-light">| EVALUACIÓN DE SERVICIO</span>
            </span>
            <a href="{{ route('ir.dashboard_cliente') }}" class="btn btn-outline-light btn-sm rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i> Volver al Panel
            </a>
        </div>
    </nav>

    <main class="container py-4 flex-grow-1">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card card-main bg-glass border-cyan-pro p-4 shadow-lg">
                    <h2 class="text-center fw-bold mb-4 text-white text-uppercase tracking-widest">
                        REPORTE DE <span class="text-cyan">CALIDAD</span>
                    </h2>
                    
                    <div class="row g-3 mb-5">
                        <div class="col-md-6">
                            <div class="info-box bg-dark-glass p-3 rounded-4 border border-secondary">
                                <span class="text-cyan d-block small fw-bold">ID EMPLEADO</span>
                                <strong class="text-white">EMP-2026-08</strong>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box bg-dark-glass p-3 rounded-4 border border-secondary">
                                <span class="text-cyan d-block small fw-bold">AGENTE ASIGNADO</span>
                                <strong class="text-white">María González</strong>
                            </div>
                        </div>
                    </div>

                    <form id="formEval">
                        <div class="question-card mb-4 p-4 rounded-4 border-glass">
                            <p class="fw-bold text-white">1. ¿El agente se identificó y lo saludó cordialmente?</p>
                            <div class="star-rating" data-question="1">
                                <i class="bi bi-star" data-value="1"></i><i class="bi bi-star" data-value="2"></i><i class="bi bi-star" data-value="3"></i><i class="bi bi-star" data-value="4"></i><i class="bi bi-star" data-value="5"></i>
                            </div>
                        </div>

                        <div class="question-card mb-4 p-4 rounded-4 border-glass">
                            <p class="fw-bold text-white">2. ¿Sintió que el agente tenía el conocimiento necesario?</p>
                            <div class="d-flex gap-3">
                                <input type="radio" class="btn-check" name="p2" id="p2_si" value="si">
                                <label class="btn btn-outline-cyan px-5 rounded-pill" for="p2_si">Sí</label>
                                <input type="radio" class="btn-check" name="p2" id="p2_no" value="no">
                                <label class="btn btn-outline-danger px-5 rounded-pill" for="p2_no">No</label>
                            </div>
                        </div>

                        <div class="question-card mb-4 p-4 rounded-4 border-glass">
                            <p class="fw-bold text-white">3. ¿El tiempo de la gestión fue adecuado?</p>
                            <div class="star-rating" data-question="3">
                                <i class="bi bi-star" data-value="1"></i><i class="bi bi-star" data-value="2"></i><i class="bi bi-star" data-value="3"></i><i class="bi bi-star" data-value="4"></i><i class="bi bi-star" data-value="5"></i>
                            </div>
                        </div>

                        <div class="question-card mb-4 p-4 rounded-4 border-glass">
                            <p class="fw-bold text-white">4. ¿Las instrucciones fueron fáciles de entender?</p>
                            <div class="star-rating" data-question="4">
                                <i class="bi bi-star" data-value="1"></i><i class="bi bi-star" data-value="2"></i><i class="bi bi-star" data-value="3"></i><i class="bi bi-star" data-value="4"></i><i class="bi bi-star" data-value="5"></i>
                            </div>
                        </div>

                        <div class="question-card mb-4 p-4 rounded-4 border-glass">
                            <p class="fw-bold text-white">5. ¿Recomendaría nuestro servicio?</p>
                            <div class="star-rating" data-question="5">
                                <i class="bi bi-star" data-value="1"></i><i class="bi bi-star" data-value="2"></i><i class="bi bi-star" data-value="3"></i><i class="bi bi-star" data-value="4"></i><i class="bi bi-star" data-value="5"></i>
                            </div>
                        </div>

        <button type="button" id="btnFinalizar" data-url="{{ route('ir.dashboard_cliente') }}" onclick="finalizar()" class="btn btn-warning-neon btn-lg w-100 mt-4 rounded-pill fw-bold py-3">
    ENVIAR EVALUACIÓN FINAL
</button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer py-4 bg-glass border-top border-secondary text-center mt-auto">
        <div class="container">
            <span class="text-white fw-bold">PRISMA GLOBAL SERVICES © 2026 Todos los derechos reservados</span>
        </div>
    </footer>

    <script src="{{ asset('js/script_evaluacion.js') }}"></script>
</body>
</html>