<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta name="description"
        content="Portfólio de Vini Aguiar - Desenvolvedor Full Stack com experiência em Laravel, APIs e infraestrutura em nuvem.">
    <meta property="og:title" content="Vini Aguiar - Desenvolvedor Full Stack">
    <meta property="og:description" content="Portfólio pessoal e profissional de Vini Aguiar.">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="pt_BR">

    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Vini Aguiar - Desenvolvedor Full Stack</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('imgs/logo.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com" fetchpriority="high">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap"
        as="style">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap">

    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        #stars-container {
            z-index: -10;
            /* Bem lá atrás */
        }

        /* Mobile: reduzir texto do Sobre Mim */
        @media (max-width: 767px) {

            #card-sobre p:nth-of-type(2),
            #card-sobre p:nth-of-type(3) {
                display: none;
            }
        }
    </style>
</head>

<body class="bg-white text-black dark:bg-black dark:text-white font-sans transition-colors duration-700" id="main-body">

    <header class="flex flex-col sm:flex-row justify-between items-center p-6 gap-4 sm:gap-0">
        <img src="{{ asset('imgs/logo_texto.svg') }}" alt="Logo Vini Aguiar"
            class="motion-logo max-w-40 ml-6 duration-700 dark:invert"
            style="transform: translateY(-200px); opacity: 0;" loading="lazy" />

        <!-- Agrupando botão de tema + idiomas -->
        <div class="flex items-center gap-4">
            <!-- Botões de idioma -->
            <nav class="flex items-center gap-4" aria-label="Language and Theme Toggle">
                <button id="lang-pt" aria-label="Mudar para Português"
                    class="px-3 py-1 text-sm rounded-full border text-current hover:text-white dark:hover:text-black border-gray-700 dark:border-gray-700 hover:bg-black dark:hover:bg-white transition-all duration-500 cursor-pointer">
                    BR
                </button>
                <button id="lang-en" aria-label="Mudar para Inglês"
                    class="px-3 py-1 text-sm rounded-full border text-current hover:text-white dark:hover:text-black border-gray-700 dark:border-gray-700 hover:bg-black dark:hover:bg-white transition-all duration-500 cursor-pointer">
                    EN
                </button>

            </nav>
            <!-- Botão de alternar tema -->
            <button id="toggle-theme" aria-label="Alternar entre tema claro e escuro"
                class="p-2 rounded-full border border-gray-700 dark:border-gray-700 hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-black transition-all duration-500 cursor-pointer">
                <span id="theme-icon" class="transition-transform duration-700 ease-in-out">
                    <!-- SVG será preenchido via JS -->
                </span>
            </button>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-4 lg:py-10">
        <section class="text-center">
            <h2 class="text-4xl sm:text-6xl md:text-8xl font-semibold" id="nome" data-motion="transition:fade">Vini
                Aguiar</h2>
            <p class="text-lg md:text-3xl mt-4 lg:mt-6 font-light" id="cargo">Desenvolvedor Full Stack</p>
        </section>

        <section id="sobre"
            class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-0 items-center text-center md:text-start">

            <div id="card-bio"
                class="motion-card mx-auto w-full md:w-auto rounded-xl border border-gray-700 dark:border-gray-300 h-full p-8 text-center backdrop-blur-sm">
                <div class="photo w-32 h-32 mx-auto rounded-full overflow-hidden">
                    <img src="{{ asset('imgs/vini.webp') }}" alt="Foto de Vinicius de Aguiar Benvinda"
                        class="object-cover w-full h-full" loading="lazy" />
                </div>
                <h3 class="text-2xl font-semibold mt-2 mb-2">Vinicius de Aguiar Benvinda</h3>
                <p>Amo música, programação e um bom café.</p>
            </div>

            <div id="card-sobre"
                class="motion-card mx-auto w-full md:w-auto rounded-xl border border-gray-700 lg:border-l-0 dark:border-gray-300 lg:col-span-2 h-full lg:mr-2 p-8 text-start flex flex-col backdrop-blur-sm">
                <h3 class="text-2xl font-semibold mb-4">Sobre Mim</h3>
                <p class="mb-3">
                    Sou desenvolvedor e UX/UI designer, apaixonado por criar experiências digitais
                    intuitivas e funcionais. Tenho mais de 3 anos de experiência com Laravel, WordPress, Flutter, n8n e
                    APIs como OpenAI e Asaas.

                </p>
                <p class="mb-3">
                    Atuo no desenvolvimento de sites, sistemas web, automações e apps sob demanda, com
                    foco em design centrado no usuário. Também trabalho com infraestrutura usando Docker e servidores
                    Linux.

                </p>
                <p>
                    Gosto de transformar ideias em soluções reais, unindo tecnologia, criatividade e
                    responsabilidade em cada projeto.
                </p>
            </div>

        </section>

        <section id="portfolio" class="mt-12">
            <div
                class="motion-card mx-auto w-full rounded-xl border border-gray-700 dark:border-gray-300 p-8 text-start backdrop-blur-sm">
                <div class="flex items-center gap-3 mb-2">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                        <path
                            d="M10 3a1 1 0 00-1 1v1H7a3 3 0 00-3 3v9a3 3 0 003 3h10a3 3 0 003-3V8a3 3 0 00-3-3h-2V4a1 1 0 00-1-1h-4zm5 3H9V4h6v2z" />
                    </svg>
                    <h3 class="text-2xl font-semibold">Portfólio</h3>
                </div>
                <p class="text-sm text-gray-600 dark:text-gray-300 mb-6">Seleção de projetos e clientes em que atuei.
                </p>

                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <li>
                        <a href="https://www.terezadiello.com.br/" target="_blank" rel="noopener noreferrer"
                            class="social-icon flex items-center justify-between w-full gap-3 px-4 py-3 rounded-lg border border-gray-700 dark:border-gray-300 hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-black overflow-hidden transition-all duration-300">
                            <span class="flex items-center gap-3 min-w-0">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                    class="w-5 h-5 shrink-0">
                                    <path
                                        d="M12 2a10 10 0 100 20 10 10 0 000-20zm6.32 6H16.2a15.7 15.7 0 00-1.64-3.69A8.03 8.03 0 0118.32 8zM12 4.06c.74.94 1.36 2.16 1.82 3.44H10.2C10.64 6.22 11.27 5 12 4.06zM8.44 8H5.68a8.03 8.03 0 013.76-3.69A15.7 15.7 0 008.44 8zm0 2a17.7 17.7 0 000 4h7.12a17.7 17.7 0 000-4H8.44zM5.68 16h2.76a15.7 15.7 0 001.64 3.69A8.03 8.03 0 015.68 16zM12 19.94c-.74-.94-1.36-2.16-1.82-3.44h3.62c-.46 1.28-1.08 2.5-1.8 3.44zM15.56 16h2.76a8.03 8.03 0 01-3.76 3.69A15.7 15.7 0 0015.56 16z" />
                                </svg>
                                <span class="truncate">terezadiello.com.br</span>
                            </span>
                            <span class="opacity-60 shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                    class="w-5 h-5 shrink-0">
                                    <path d="M14 3h7v7h-2V6.41l-9.29 9.3-1.42-1.42 9.3-9.29H14V3z" />
                                </svg>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="https://modernaambientes.com.br/" target="_blank" rel="noopener noreferrer"
                            class="social-icon flex items-center justify-between w-full gap-3 px-4 py-3 rounded-lg border border-gray-700 dark:border-gray-300 hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-black overflow-hidden transition-all duration-300">
                            <span class="flex items-center gap-3 min-w-0">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                    class="w-5 h-5 shrink-0">
                                    <path
                                        d="M12 2a10 10 0 100 20 10 10 0 000-20zm6.32 6H16.2a15.7 15.7 0 00-1.64-3.69A8.03 8.03 0 0118.32 8zM12 4.06c.74.94 1.36 2.16 1.82 3.44H10.2C10.64 6.22 11.27 5 12 4.06zM8.44 8H5.68a8.03 8.03 0 013.76-3.69A15.7 15.7 0 008.44 8zm0 2a17.7 17.7 0 000 4h7.12a17.7 17.7 0 000-4H8.44zM5.68 16h2.76a15.7 15.7 0 001.64 3.69A8.03 8.03 0 015.68 16zM12 19.94c-.74-.94-1.36-2.16-1.82-3.44h3.62c-.46 1.28-1.08 2.5-1.8 3.44zM15.56 16h2.76a8.03 8.03 0 01-3.76 3.69A15.7 15.7 0 0015.56 16z" />
                                </svg>
                                <span class="truncate">modernaambientes.com.br</span>
                            </span>
                            <span class="opacity-60 shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                    class="w-5 h-5 shrink-0">
                                    <path d="M14 3h7v7h-2V6.41l-9.29 9.3-1.42-1.42 9.3-9.29H14V3z" />
                                </svg>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="https://fluxomed.vaguiarb.dev/" target="_blank" rel="noopener noreferrer"
                            class="social-icon flex items-center justify-between w-full gap-3 px-4 py-3 rounded-lg border border-gray-700 dark:border-gray-300 hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-black overflow-hidden transition-all duration-300">
                            <span class="flex items-center gap-3 min-w-0">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                    class="w-5 h-5 shrink-0">
                                    <path
                                        d="M12 2a10 10 0 100 20 10 10 0 000-20zm6.32 6H16.2a15.7 15.7 0 00-1.64-3.69A8.03 8.03 0 0118.32 8zM12 4.06c.74.94 1.36 2.16 1.82 3.44H10.2C10.64 6.22 11.27 5 12 4.06zM8.44 8H5.68a8.03 8.03 0 013.76-3.69A15.7 15.7 0 008.44 8zm0 2a17.7 17.7 0 000 4h7.12a17.7 17.7 0 000-4H8.44zM5.68 16h2.76a15.7 15.7 0 001.64 3.69A8.03 8.03 0 015.68 16zM12 19.94c-.74-.94-1.36-2.16-1.82-3.44h3.62c-.46 1.28-1.08 2.5-1.8 3.44zM15.56 16h2.76a8.03 8.03 0 01-3.76 3.69A15.7 15.7 0 0015.56 16z" />
                                </svg>
                                <span class="truncate">fluxomed.vaguiarb.dev</span>
                            </span>
                            <span class="opacity-60 shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                    class="w-5 h-5 shrink-0">
                                    <path d="M14 3h7v7h-2V6.41l-9.29 9.3-1.42-1.42 9.3-9.29H14V3z" />
                                </svg>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="https://woodwork.vaguiarb.dev/" target="_blank" rel="noopener noreferrer"
                            class="social-icon flex items-center justify-between w-full gap-3 px-4 py-3 rounded-lg border border-gray-700 dark:border-gray-300 hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-black overflow-hidden transition-all duration-300">
                            <span class="flex items-center gap-3 min-w-0">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                    class="w-5 h-5 shrink-0">
                                    <path
                                        d="M12 2a10 10 0 100 20 10 10 0 000-20zm6.32 6H16.2a15.7 15.7 0 00-1.64-3.69A8.03 8.03 0 0118.32 8zM12 4.06c.74.94 1.36 2.16 1.82 3.44H10.2C10.64 6.22 11.27 5 12 4.06zM8.44 8H5.68a8.03 8.03 0 013.76-3.69A15.7 15.7 0 008.44 8zm0 2a17.7 17.7 0 000 4h7.12a17.7 17.7 0 000-4H8.44zM5.68 16h2.76a15.7 15.7 0 001.64 3.69A8.03 8.03 0 015.68 16zM12 19.94c-.74-.94-1.36-2.16-1.82-3.44h3.62c-.46 1.28-1.08 2.5-1.8 3.44zM15.56 16h2.76a8.03 8.03 0 01-3.76 3.69A15.7 15.7 0 0015.56 16z" />
                                </svg>
                                <span class="truncate">woodwork.vaguiarb.dev</span>
                            </span>
                            <span class="opacity-60 shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                    class="w-5 h-5 shrink-0">
                                    <path d="M14 3h7v7h-2V6.41l-9.29 9.3-1.42-1.42 9.3-9.29H14V3z" />
                                </svg>
                            </span>
                        </a>
                    </li>
                </ul>
            </div>
        </section>
    </main>
    <div id="cursor-trails" class="hidden lg:block pointer-events-none fixed top-0 left-0 w-full h-full z-50">
        <!-- Trails serão criados via JS -->
    </div>
    <div id="stars-container" class="fixed top-0 left-0 w-full h-full overflow-hidden pointer-events-none"></div>
    <footer class="text-center py-4 text-sm text-gray-500 dark:text-gray-400">
        © 2025 Vinicius de Aguiar Benvinda. Todos os direitos reservados.
    </footer>

</body>

</html>
