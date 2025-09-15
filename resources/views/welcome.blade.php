<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Styles / Scripts -->
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    </head>
    <body class="bg-[#edecf3] text-[#ffffff] flex pb-0 lg:pb-0 p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col">
        <header class="w-full lg:max-w-8xl max-w-[1440px] bg-[#000000] p-[1rem] rounded-2xl text-sm mb-6 not-has-[nav]:hidden flex items-center justify-between">
            <h1 class="text-3xl">Pívot<span class="text-[#7194b3]">Gestión</span></h1>
            @if (Route::has('login'))
                <nav class="flex items-center justify-end gap-4">
                    @auth
                    <div class="relative">
                        <details class="relative">
                            <summary
                            class="flex items-center space-x-2 cursor-pointer list-none text-gray-700 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded"
                            aria-haspopup="true"
                            >
                            <span>{{ Auth::user()->name }}</span>
                            <svg
                                class="w-4 h-4 text-gray-500"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                viewBox="0 0 24 24"
                                aria-hidden="true"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                            </summary>

                            <div
                            class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-md shadow-lg py-1 z-20"
                            role="menu"
                            >
                            <a
                                href="{{ route('logout') }}"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                                role="menuitem"
                            >
                                {{ __('Logout') }}
                            </a>
                            </div>
                        </details>

                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                            @csrf
                        </form>
                    </div>

                    @else
                        <a
                            href="{{ route('login') }}"
                            class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] text-[#1b1b18] border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal"
                        >
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a
                                href="{{ route('register') }}"
                                class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">
                                Register
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
        </header>
        <div class=" w-full transition-opacity opacity-100 duration-750 lg:grow starting:opacity-0">
            <main class="flex w-full items-center flex-col lg:flex-col">
                <section class="w-full relative flex justify-center items-center top-0 h-[30rem] bg-neutral-900/50 rounded-[2rem]">
                    <img src="{{ asset('image/fondo.webp') }}" alt="" class="w-full object-cover absolute z-[-1] top-0 h-[30rem] rounded-[2rem]">
                    <section class="w-full p-3 px-[4rem] flex gap-6 flex-col text-white">
                        <h2 class="text-left w-[60%] text-6xl">Transforma  <span class="text-[#324A5F]"> tu Negocio</span></h2>
                        <p class="text-left text-2xl w-[50%]">Ayudamos a empresas a superar desafíos y a capitalizar oportunidades. A través de nuestra experiencia en consultoria, te guiamos hacia un crecimiento sostenible y una ventaja competitiva.</p>
                    </section>
                </section>
                <section class=" py-4 sm:py-24">
                    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="text-center mb-12 sm:mb-16">
                            <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900">
                                Nuestra Historia
                            </h2>
                            <p class="mt-4 text-lg text-gray-600 max-w-2xl mx-auto">
                                En Pivot Gestión, nos apasiona el crecimiento. Conoce los principios que nos guían en cada proyecto y que nos definen como el socio estratégico ideal para tu negocio.
                            </p>
                            <img src="{{ asset('image/historia.webp') }}" alt="" class="w-full object-cover mt-[1rem] top-0 h-[30rem] rounded-[2rem]">
                        </div>
                    </div>
                </section>
                <section class="bg-white lg:max-w-6xl max-w-[1440px] py-16 sm:py-24">
                    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">

                        <div class="md:order-1">
                            <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 leading-tight mb-4">
                            Sobre Pivot Gestión
                            </h2>
                            <p class="text-lg text-gray-600 mb-6">
                            En <strong>Pivot Gestión</strong>, nuestra misión es ser el socio estratégico que tu empresa necesita para alcanzar sus metas más ambiciosas. Nos dedicamos a transformar desafíos en oportunidades, ofreciendo consultoría empresarial con un enfoque único: la flexibilidad y la adaptación.
                            </p>
                            <p class="text-lg text-gray-600 mb-6">
                            Nuestra experiencia nos permite entender que cada negocio es diferente. Por eso, no ofrecemos soluciones predefinidas; en su lugar, nos sumergimos en tus operaciones para diseñar estrategias personalizadas que impulsen un crecimiento sostenible y rentable. Nos apasiona ver a nuestros clientes prosperar, sabiendo que nuestro trabajo ayuda a construir empresas más sólidas, eficientes y preparadas para el futuro.
                            </p>
                            <a href="#contacto" class="inline-flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 transition-colors duration-300">
                            Contáctanos
                            </a>
                        </div>

                        <div class="md:order-2">
                        <img src="{{ asset('image/manos.webp') }}" alt="" class="w-full object-cover mt-[1rem] top-0 h-[30rem] rounded-[2rem]">
                        </div>

                        </div>
                    </div>
                    </section>
                <!-- <section class="w-full lg:max-w-6xl max-w-[1440px] text-sm py-[2rem]">
                    <h2 class="text-3xl text-[#324A5F] font-bold">Productos disponibles</h2>
                    <p class="text-xl pt-[1rem]">Productos reparados que son vendidos a un costo comodo.</p>
                    <article class="py-[2rem] flex items-center gap-2 justify-between">
                        @for ($i = 0; $i < 4; $i++)
                        <div class="max-w-[16rem] bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
                            <img class="w-full h-48 object-contain" src="https://c1.neweggimages.com/productimage/nb640/19-118-466-04.jpg" alt="Nombre del producto" />
                            
                            <div class="p-4">
                                <h3 class="text-lg font-semibold text-gray-800">Procesador Intel Core i7</h3>
                                <p class="mt-2 text-sm text-gray-600">Octa-core, 3.8GHz, compatible con socket LGA1200</p>
                                <div class="mt-4 flex items-center justify-between">
                                <span class="text-xl font-bold text-[#324A5F]">S/250.00</span>
                                <button class="bg-red-600 text-white px-4 py-2 rounded hover:bg-emerald-700 transition-colors duration-300">
                                    Comprar
                                </button>
                                </div>
                            </div>
                        </div>
                        @endfor
                    </article>
                </section> -->
                <section class="w-full lg:max-w-6xl max-w-[1440px] text-sm py-[2rem]">
                    <h2 class="text-3xl text-[#324A5F] font-bold">Sobre nosotros</h2>
                    <article class="flex gap-3 py-[2rem]">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6 max-w-6xl mx-auto">
                            <!-- Cuadro 1 -->
                            <div class="bg-white rounded-lg shadow-md p-6 flex flex-col items-center text-center hover:shadow-xl transition-shadow">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mb-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L15 12m0 0L9.75 7m5.25 5h-9" />
                            </svg>
                            <h2 class="text-xl font-semibold mb-2">Misión</h2>
                            <p class="text-gray-600">Impulsar el crecimiento sostenible de las empresas con estrategias de consultoría flexibles y orientadas a resultados.</p>
                            </div>

                            <!-- Cuadro 2 -->
                            <div class="bg-white rounded-lg shadow-md p-6 flex flex-col items-center text-center hover:shadow-xl transition-shadow">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mb-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.1 0-2 .9-2 2v4h4v-4c0-1.1-.9-2-2-2z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12v6a2 2 0 01-2 2H6a2 2 0 01-2-2v-6" />
                            </svg>
                            <h2 class="text-xl font-semibold mb-2">Visión</h2>
                            <p class="text-gray-600">Ser el socio estratégico líder, reconocido por nuestra capacidad para transformar desafíos en oportunidades de éxito para nuestros clientes.</p>
                            </div>

                            <!-- Cuadro 3 -->
                            <div class="bg-white rounded-lg shadow-md p-6 flex flex-col items-center text-center hover:shadow-xl transition-shadow">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mb-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L15 12m0 0L9.75 7m5.25 5h-9" />
                            </svg>
                            <h2 class="text-xl font-semibold mb-2">Valores</h2>
                            <p class="text-gray-600">Ofrecemos Adaptabilidad, Excelencia, Integridad y Colaboración</p>
                            </div>

                            <!-- Cuadro 4 -->
                            <div class="bg-white rounded-lg shadow-md p-6 flex flex-col items-center text-center hover:shadow-xl transition-shadow">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mb-4 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            <h2 class="text-xl font-semibold mb-2">Otros</h2>
                            <p class="text-gray-600">Nuestra experiencia nos permite entender que cada negocio es diferente.</p>
                            </div>
                        </div>
                        <img src="{{ asset('image/fondoservice.webp') }}" alt="" class="w-[30rem]">
                    </article>
                </section>
                <section class="w-full lg:max-w-6xl max-w-[1440px] text-sm py-[2rem]">
                    <h2 class="text-3xl text-[#324A5F] font-bold">Ubicanos</h2>
                    <p class="text-xl text-[#000000] pt-[1rem]">Nos encontramos en el corazón de la ciudad, facilitando el acceso rápido y cómodo para todos nuestros clientes. Visítanos en nuestra oficina para recibir atención personalizada y soporte técnico de alta calidad. Estamos ubicados cerca de puntos de referencia importantes y con fácil acceso en transporte público y en coche.</p>
                    <article class="py-[2rem]">
                    <iframe
                        class="w-full h-[20rem]"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3875.306495674223!2d-89.22230668434357!3d13.698532790344213!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8f633a3a38138d4b%3A0x1a3ef0e9e3f7e37e!2sSan%20Salvador!5e0!3m2!1ses!2ssv!4v1694160000000!5m2!1ses!2ssv"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Mapa de ubicación"
                    ></iframe>
                    </article>
                </section>
            </main>
        </div>

        @if (Route::has('login'))
            <div class="h-14.5 hidden lg:block"></div>
        @endif
        <footer class="bg-[#0C1821] text-gray-300 py-8 w-full">
            <div class="max-w-6xl mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Logo y descripción -->
                <div>
                <h3 class="text-2xl font-bold text-white mb-3">Pívot Gestión</h3>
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

    </body>
</html>
