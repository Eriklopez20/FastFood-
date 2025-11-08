<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FastFood | Registro</title>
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

        .register-card {
            background-color: #fff;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            padding: 3rem 2rem;
            width: 100%;
            max-width: 480px;
            text-align: center;
        }

        .register-card img {
            width: 100px;
            margin-bottom: 1rem;
        }

        .register-card h3 {
            font-weight: bold;
            color: #dc3545;
        }

        .form-control {
            border-radius: 10px;
        }

        .btn-register {
            background-color: #dc3545;
            border: none;
            border-radius: 10px;
            font-weight: bold;
            padding: 10px;
        }

        .btn-register:hover {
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

    <div class="register-card">
        <img src="{{ asset('fastfood/images/icon/burger.svg') }}" alt="FastFood Logo">
        <h3>Crea tu cuenta</h3>
        <p class="text-muted mb-4">Únete al sistema de inventario y ventas FastFood</p>

        <x-validation-errors class="mb-3" />

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3 text-start">
                <label for="name" class="form-label fw-semibold">Nombre completo</label>
                <input id="name" type="text" name="name" class="form-control" :value="old('name')" required autofocus autocomplete="name">
            </div>

            <div class="mb-3 text-start">
                <label for="email" class="form-label fw-semibold">Correo electrónico</label>
                <input id="email" type="email" name="email" class="form-control" :value="old('email')" required autocomplete="username">
            </div>

            <div class="mb-3 text-start">
                <label for="password" class="form-label fw-semibold">Contraseña</label>
                <input id="password" type="password" name="password" class="form-control" required autocomplete="new-password">
            </div>

            <div class="mb-3 text-start">
                <label for="password_confirmation" class="form-label fw-semibold">Confirmar contraseña</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required autocomplete="new-password">
            </div>

            @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                <div class="form-check text-start mb-3">
                    <input type="checkbox" name="terms" id="terms" required class="form-check-input">
                    <label for="terms" class="form-check-label small">
                        Acepto los 
                        <a href="{{ route('terms.show') }}" target="_blank" class="text-danger text-decoration-none">Términos de servicio</a> 
                        y la 
                        <a href="{{ route('policy.show') }}" target="_blank" class="text-danger text-decoration-none">Política de privacidad</a>.
                    </label>
                </div>
            @endif

            <button type="submit" class="btn btn-register w-100 mb-3">Registrar cuenta</button>

            <div class="footer-text">
                <small>¿Ya tienes una cuenta? 
                    <a href="{{ route('login') }}">Inicia sesión aquí</a>
                </small>
            </div>
        </form>
    </div>

</body>
</html>
