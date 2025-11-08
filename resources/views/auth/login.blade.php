<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FastFood | Iniciar Sesión</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="{{ asset('fastfood/images/icon/burger_roja.svg') }}">
    <style>
        body {
            background: radial-gradient(circle at top left, #ff3c00, #121212);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
        }

        .login-card {
            background-color: #fff;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            padding: 3rem 2rem;
            width: 100%;
            max-width: 420px;
            text-align: center;
        }

        .login-card img {
            width: 100px;
            margin-bottom: 1rem;
        }

        .login-card h3 {
            font-weight: bold;
            color: #dc3545;
        }

        .form-control {
            border-radius: 10px;
        }

        .btn-login {
            background-color: #dc3545;
            border: none;
            border-radius: 10px;
            font-weight: bold;
            padding: 10px;
        }

        .btn-login:hover {
            background-color: #b32a37;
        }

        .footer-text {
            margin-top: 15px;
            font-size: 0.9rem;
            color: #777;
        }

        .footer-text a {
            color: #dc3545;
            text-decoration: none;
        }

        .footer-text a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <img src="{{ asset('fastfood/images/icon/burger.svg') }}" alt="FastFood Logo">
        <h3>Bienvenido a FastFood</h3>
        <p class="text-muted mb-4">Sistema de inventario y ventas</p>

        <x-validation-errors class="mb-3" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3 text-start">
                <label for="email" class="form-label fw-semibold">Correo Electrónico</label>
                <input id="email" type="email" name="email" class="form-control" :value="old('email')" required autofocus autocomplete="username">
            </div>

            <div class="mb-3 text-start">
                <label for="password" class="form-label fw-semibold">Contraseña</label>
                <input id="password" type="password" name="password" class="form-control" required autocomplete="current-password">
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="form-check">
                    <input type="checkbox" id="remember_me" name="remember" class="form-check-input">
                    <label class="form-check-label small" for="remember_me">Recordarme</label>
                </div>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="small text-danger">¿Olvidaste tu contraseña?</a>
                @endif
            </div>

            <button type="submit" class="btn btn-login w-100">Iniciar Sesión</button>
        </form>

        <div class="footer-text">
            <small>© {{ date('Y') }} FastFood. Todos los derechos reservados.</small>
        </div>
    </div>

</body>
</html>
