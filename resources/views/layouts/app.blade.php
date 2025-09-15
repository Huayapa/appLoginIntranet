<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts -->
    <script src="https://cdn.tailwindcss.com"></script>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light  bg-[#0C1821] text-[#ffffff] shadow-sm py-[1rem]">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <h1 class="text-3xl text-[#ffffff]">Pívot<span class="text-[#324A5F]">Gestión</span></h1>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class=" navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">

                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        
                        <!-- Authentication Links -->
                       
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item block text-[#ffffff]">
                                    <a class="nav-link text-[#ffffff]" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link text-[#ffffff]" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item text-[#ffffff]" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4 flex items-center justify-center min-h-[80dvh]">
            @yield('content')
        </main>
        <footer class="bg-[#0C1821] text-gray-300 py-8 w-full">
            <div class="max-w-6xl mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Logo y descripción -->
                <div>
                <h3 class="text-2xl font-bold text-white mb-3">Pívot gestión</h3>
                <p class="text-gray-400">
                    Soluciones rápidas y confiables para tu computadora. Reparación, mantenimiento, recuperación de datos y más.
                </p>
                </div>

                <!-- Enlaces útiles -->
                <div>
                <h4 class="text-xl font-semibold text-white mb-3">Enlaces útiles</h4>
                <ul>
                    <li class="mb-2 hover:text-white cursor-pointer">Inicio</li>
                    <li class="mb-2 hover:text-white cursor-pointer">Servicios</li>
                    <li class="mb-2 hover:text-white cursor-pointer">Precios</li>
                    <li class="mb-2 hover:text-white cursor-pointer">Contacto</li>
                </ul>
                </div>

                <!-- Contacto -->
                <div>
                <h4 class="text-xl font-semibold text-white mb-3">Contacto</h4>
                <p class="mb-2">📍 Calle Falsa 123, Ciudad</p>
                <p class="mb-2">📞 +1 234 567 890</p>
                <p class="mb-2">✉️ contacto@pcservices.com</p>
                <div class="flex space-x-4 mt-4">
                    <a href="#" aria-label="Facebook" class="hover:text-white">
                    <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M22 12a10 10 0 10-11.5 9.85v-6.97h-2.9v-2.9h2.9v-2.2c0-2.88 1.74-4.47 4.38-4.47 1.27 0 2.6.23 2.6.23v2.86h-1.47c-1.45 0-1.9.9-1.9 1.82v2.27h3.23l-.52 2.9h-2.7v6.97A10 10 0 0022 12z"/></svg>
                    </a>
                    <a href="#" aria-label="Twitter" class="hover:text-white">
                    <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M23 3a10.9 10.9 0 01-3.14.86 4.48 4.48 0 001.98-2.48 9.09 9.09 0 01-2.88 1.1A4.52 4.52 0 0016.11 2c-2.5 0-4.51 2-4.51 4.49 0 .35.04.7.11 1.04A12.82 12.82 0 013 3.15a4.49 4.49 0 001.4 6 4.48 4.48 0 01-2.04-.57v.06c0 2.22 1.56 4.07 3.63 4.5a4.5 4.5 0 01-2.03.08c.57 1.8 2.23 3.12 4.2 3.15A9.04 9.04 0 013 18.54a12.75 12.75 0 006.92 2"/></svg>
                    </a>
                    <a href="#" aria-label="Instagram" class="hover:text-white">
                    <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M7.75 2h8.5A5.75 5.75 0 0122 7.75v8.5A5.75 5.75 0 0116.25 22h-8.5A5.75 5.75 0 012 16.25v-8.5A5.75 5.75 0 017.75 2zm0 2A3.75 3.75 0 004 7.75v8.5A3.75 3.75 0 007.75 20h8.5A3.75 3.75 0 0020 16.25v-8.5A3.75 3.75 0 0016.25 4h-8.5zm8.5 1.5a1.25 1.25 0 110 2.5 1.25 1.25 0 010-2.5zm-4.25 2.75a5.25 5.25 0 110 10.5 5.25 5.25 0 010-10.5zm0 2a3.25 3.25 0 100 6.5 3.25 3.25 0 000-6.5z"/></svg>
                    </a>
                </div>
                </div>
            </div>
            <div class="text-center text-white mt-8 text-sm">
                &copy; 2025 Pívot Gestión. Todos los derechos reservados.
            </div>
        </footer>
    </div>
</body>
</html>
