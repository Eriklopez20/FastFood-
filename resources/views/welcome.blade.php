<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'FastFood') }}</title>

    <link href="https://fonts.bunny.net/css?family=poppins:400,600,700" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-orange-100 via-amber-50 to-yellow-50 flex flex-col items-center justify-center text-gray-800">

    {{-- NAV SUPERIOR --}}
    <header class="absolute top-0 right-0 left-0 flex justify-between items-center px-6 py-4">
        <h1 class="text-2xl font-bold text-orange-600">🍔 Fast<span class="text-gray-900">Food</span></h1>

        @if (Route::has('login'))
            <nav class="flex gap-3">
                @auth
                    <a href="{{ url('/dashboard') }}"
                        class="px-5 py-2 bg-orange-600 hover:bg-orange-700 text-white font-medium rounded-full shadow transition">
                        Ir al Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                        class="px-5 py-2 text-gray-800 hover:text-orange-700 font-semibold transition">Iniciar sesión</a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                            class="px-5 py-2 bg-orange-500 hover:bg-orange-600 text-white font-medium rounded-full shadow transition">
                            Registrarse
                        </a>
                    @endif
                @endauth
            </nav>
        @endif
    </header>

    {{-- CONTENIDO PRINCIPAL --}}
    <main class="flex flex-col lg:flex-row items-center justify-center mt-16 lg:mt-0 max-w-6xl gap-10 px-6">

        {{-- Lado Izquierdo --}}
        <section class="flex-1 text-center lg:text-left">
            <h2 class="text-5xl font-extrabold leading-tight mb-4">
                Bienvenido a <span class="text-orange-600">FastFood</span>
            </h2>
            <p class="text-lg text-gray-600 mb-6">
                El sistema inteligente de gestión y ventas para tu restaurante.  
                Administra pedidos, comandas y ventas desde una sola plataforma 🍟
            </p>

            <div class="flex flex-col sm:flex-row justify-center lg:justify-start gap-4">
                <a href="{{ route('login') }}"
                   class="bg-orange-600 text-white px-6 py-3 rounded-full font-semibold hover:bg-orange-700 transition">
                    Comenzar ahora
                </a>
                <a href="https://laravel.com/docs"
                   target="_blank"
                   class="border border-orange-600 text-orange-600 px-6 py-3 rounded-full font-semibold hover:bg-orange-50 transition">
                    Ver documentación
                </a>
            </div>
        </section>

        {{-- Lado Derecho: Animación --}}
        <section class="flex-1 flex justify-center items-center">
            <lottie-player
                src="https://assets9.lottiefiles.com/packages/lf20_3vbOcw.json"
                background="transparent"
                speed="1"
                style="width: 400px; height: 400px;"
                loop
                autoplay>
            </lottie-player>
        </section>

    </main>

    {{-- FOOTER --}}
    <footer class="absolute bottom-4 text-sm text-gray-500">
        Desarrollado con ❤️ por <span class="text-orange-600 font-medium">FastFood Team</span> · Laravel {{ app()->version() }}
    </footer>

</body>
</html>
