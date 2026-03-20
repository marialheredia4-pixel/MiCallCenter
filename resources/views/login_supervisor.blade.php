<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Supervisor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/style_login_general.css') }}">
</head>
<body class="vh-100 d-flex align-items-center justify-content-center">

    <div class="bg-glow"></div>

    <div class="login-card text-center shadow">
        <a href="{{ route('ir.seleccion') }}" class="text-decoration-none text-muted small mb-3 d-block text-start">
            <i class="bi bi-arrow-left"></i> Volver a selección de rol
        </a>

        <div class="icon-header bg-supervisor">
            <i class="bi bi-shield-lock"></i>
        </div>

        <h2 class="fw-bold main-title">PRISMA GLOBAL SERVICES</h2>
        <p class="tech-tag">Ingreso como Supervisor</p>

        <div class="text-start mt-4">
            <div class="mb-3">
                <label class="form-label fw-bold">Email de Administrador</label>
                <input type="email" class="form-control" placeholder="admin@prisma.com" id="emailAdmin">
            </div>
            <div class="mb-4">
                <label class="form-label fw-bold">Contraseña</label>
                <input type="password" class="form-control" placeholder="••••••••" id="passAdmin">
            </div>

            <a href="{{ route('ir.supervisor') }}" class="btn btn-login w-100 btn-supervisor mb-4 d-flex align-items-center justify-content-center" style="text-decoration: none; height: 3.5rem;">
                Iniciar Sesión
            </a>
        </div>

        <div class="demo-box text-center">
            Demo: Use el email según el rol seleccionado y contraseña: 123456
        </div>
    </div>

    {{-- <script src="{{ asset('js/script_login.js') }}"></script> --}}
</body>
</html>