<!DOCTYPE html>
<html lang="es" class="h-100">
<head>
    <meta charset="UTF-8">
    <title>Prisma | Soluciones Tecnológicas a tu Medida</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/style_inicio.css') }}">
</head>
<body class="bg-main d-flex flex-column h-100">

    <div class="bg-glow"></div>

    <nav class="navbar navbar-dark bg-glass border-bottom border-secondary py-3">
        <div class="container d-flex justify-content-between align-items-center">
            <span class="navbar-brand fw-bold fs-3 tracking-widest text-cyan-neon">PRISMA</span>
            <div class="d-flex align-items-center text-white">
                <i class="bi bi-clock me-2 text-cyan-neon"></i>
                <div id="realtime-clock" class="fw-bold fs-5 me-3">00:00:00</div>
                <span class="badge bg-dark text-cyan-neon border border-cyan-neon small">LIVE OPS</span>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        <section class="hero-section py-5 mt-4">
            <div class="container text-center py-5">
                <h5 class="text-cyan-neon text-uppercase fw-bold mb-3 tracking-widest">Efficiency & Innovation</h5>
                <h1 class="display-3 fw-bold text-white mb-4">Conectando Voces, <br><span class="text-gradient">Generando Soluciones</span></h1>
                <p class="lead text-white-50 mb-5 px-md-5 mx-auto" style="max-width: 800px;">
                    Optimizamos la comunicación de tu Call Center con tecnología de vanguardia. Conectamos talento, supervisión y clientes en un solo ecosistema inteligente.
                </p>
                
                <div class="d-flex justify-content-center gap-3">
                    <a href="{{ route('ir.seleccion') }}" class="btn btn-cyan-pro px-5 py-3 fw-bold shadow-cyan text-uppercase">
                        ACCEDER AL ECOSISTEMA <i class="bi bi-cpu ms-2"></i>
                    </a>
                </div>
            </div>
        </section>

        <section class="py-5 bg-glass-dark border-top border-bottom border-secondary">
            <div class="container">
                <div class="row g-4 text-center">
                    <div class="col-md-4">
                        <div class="pilar-card p-4">
                            <div class="icon-circle-lg bg-cyan-soft text-cyan-neon mb-3 mx-auto shadow-cyan-icon">
                                <i class="bi bi-lightning-charge"></i>
                            </div>
                            <h4 class="text-white fw-bold">Eficiencia</h4>
                            <p class="text-white-50 small">Reducción de tiempos de respuesta y optimización de flujos de trabajo.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="pilar-card p-4">
                            <div class="icon-circle-lg bg-cyan-soft text-cyan-neon mb-3 mx-auto shadow-cyan-icon">
                                <i class="bi bi-shield-lock"></i>
                            </div>
                            <h4 class="text-white fw-bold">Seguridad</h4>
                            <p class="text-white-50 small">Protocolos de grado bancario para la protección de datos sensibles.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="pilar-card p-4">
                            <div class="icon-circle-lg bg-cyan-soft text-cyan-neon mb-3 mx-auto shadow-cyan-icon">
                                <i class="bi bi-graph-up-arrow"></i>
                            </div>
                            <h4 class="text-white fw-bold">Innovación</h4>
                            <p class="text-white-50 small">Integración de IA para elevar el estándar de tu servicio.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-5">
            <div class="container">
                <div class="row text-center g-4">
                    <div class="col-6 col-md-3">
                        <h3 class="text-cyan-neon fw-bold mb-0">+99.9%</h3>
                        <small class="text-white-50 text-uppercase tracking-wider">Uptime</small>
                    </div>
                    <div class="col-6 col-md-3">
                        <h3 class="text-white fw-bold mb-0">2.4M</h3>
                        <small class="text-white-50 text-uppercase tracking-wider">Atenciones</small>
                    </div>
                    <div class="col-6 col-md-3">
                        <h3 class="text-cyan-neon fw-bold mb-0">15ms</h3>
                        <small class="text-white-50 text-uppercase tracking-wider">Latencia</small>
                    </div>
                    <div class="col-6 col-md-3">
                        <h3 class="text-white fw-bold mb-0">+500</h3>
                        <small class="text-white-50 text-uppercase tracking-wider">Partners</small>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer py-4 bg-glass border-top border-secondary text-center mt-auto">
        <div class="container">
            <span class="text-white-50 fw-bold small text-uppercase tracking-widest">PRISMA GLOBAL SERVICES © 2026 | OPERATIONAL COMMAND CENTER</span>
        </div>
    </footer>

    <script src="{{ asset('js/script_inicio.js') }}"></script>
</body>
</html>