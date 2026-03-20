<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prisma - Login Empleado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/style_login_general.css') }}">
</head>
<body class="vh-100 d-flex align-items-center justify-content-center">

    <div class="bg-glow"></div>

    <div class="container d-flex justify-content-center">
        <div class="login-card text-center shadow">
            <a href="{{ route('ir.seleccion') }}" class="text-decoration-none text-muted small mb-3 d-block text-start">
                <i class="bi bi-arrow-left"></i> Volver a selección de rol
            </a>

            <div class="icon-header bg-empleado">
                <i class="bi bi-headset"></i>
            </div>

            <h2 class="fw-bold main-title">PRISMA GLOBAL SERVICES</h2>
            <p class="tech-tag">Ingreso como Empleado</p>

            <form action="#" class="text-start mt-4">
                <div class="mb-3">
                    <label class="form-label tech-label">Email Institucional</label>
                    <input type="email" class="form-control tech-input" placeholder="empleado@prisma.com" required>
                </div>
                <div class="mb-4">
                    <label class="form-label tech-label">Contraseña</label>
                    <input type="password" class="form-control tech-input" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn btn-login w-100 btn-empleado mb-4">
                    INICIAR SESIÓN
                </button>
            </form>

            <div class="demo-box text-center">
                Demo: Use el email según el rol seleccionado y contraseña: 123456
            </div>
        </div>
    </div>

    <script src="{{ asset('js/script_login.js') }}"></script>
</body>
</html>