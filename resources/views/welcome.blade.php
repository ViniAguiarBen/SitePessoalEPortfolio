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
            class="mt-12 grid grid-cols-1 md:grid-cols-4 gap-6 lg:gap-0 items-center text-center md:text-start">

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

            <div id="card-contatos"
                class="motion-card mx-auto w-full md:w-auto rounded-xl border border-gray-700 dark:border-gray-300 h-full p-8 text-start flex flex-col backdrop-blur-sm">
                <h3 class="text-2xl font-semibold mb-3">Arcade</h3>
                <div
                    class="relative h-36 md:h-40 rounded-lg border border-dashed border-gray-700 dark:border-gray-300 overflow-hidden">
                    <canvas id="mini-game" class="absolute inset-0 w-full h-full"></canvas>
                </div>
                <div class="mt-4 border-t border-gray-700 dark:border-gray-300"></div>
                <h4 class="mt-3 mb-2 text-sm font-semibold tracking-wide uppercase opacity-80">Contatos</h4>
                <div class="flex items-center justify-between">
                    <a href="https://github.com/seu-usuario" target="_blank" rel="noopener noreferrer"
                        class="w-12 h-12 grid place-items-center rounded-lg border border-gray-700 dark:border-gray-300 hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-black transition-all duration-300">
                        <span class="sr-only">GitHub</span>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                            <path
                                d="M12 2C6.48 2 2 6.58 2 12.26c0 4.52 2.87 8.35 6.84 9.7.5.1.68-.22.68-.48 0-.24-.01-.87-.01-1.71-2.78.62-3.37-1.36-3.37-1.36-.45-1.18-1.12-1.49-1.12-1.49-.92-.64.07-.63.07-.63 1.02.07 1.56 1.07 1.56 1.07.9 1.57 2.36 1.12 2.94.86.09-.67.35-1.12.63-1.38-2.22-.26-4.56-1.14-4.56-5.08 0-1.12.39-2.03 1.03-2.75-.1-.26-.45-1.3.1-2.7 0 0 .84-.27 2.75 1.05.8-.23 1.66-.34 2.52-.34s1.72.11 2.52.34c1.9-1.32 2.75-1.05 2.75-1.05.55 1.4.2 2.44.1 2.7.64.72 1.03 1.63 1.03 2.75 0 3.95-2.34 4.82-4.57 5.08.36.32.68.94.68 1.9 0 1.37-.01 2.47-.01 2.81 0 .27.18.59.69.48A10.04 10.04 0 0022 12.26C22 6.58 17.52 2 12 2z" />
                        </svg>
                    </a>
                    <a href="https://www.linkedin.com/in/seu-usuario" target="_blank" rel="noopener noreferrer"
                        class="w-12 h-12 grid place-items-center rounded-lg border border-gray-700 dark:border-gray-300 hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-black transition-all duration-300">
                        <span class="sr-only">LinkedIn</span>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                            <path
                                d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.44-2.14 2.94v5.67H9.34V9h3.42v1.56h.05c.48-.91 1.64-1.86 3.38-1.86 3.62 0 4.29 2.38 4.29 5.48v6.27zM5.34 7.44a2.07 2.07 0 110-4.14 2.07 2.07 0 010 4.14zM7.12 20.45H3.56V9h3.56v11.45z" />
                        </svg>
                    </a>
                    <a href="https://instagram.com/seu-usuario" target="_blank" rel="noopener noreferrer"
                        class="w-12 h-12 grid place-items-center rounded-lg border border-gray-700 dark:border-gray-300 hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-black transition-all duration-300">
                        <span class="sr-only">Instagram</span>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                            class="w-6 h-6">
                            <path
                                d="M7 2h10a5 5 0 015 5v10a5 5 0 01-5 5H7a5 5 0 01-5-5V7a5 5 0 015-5zm0 2a3 3 0 00-3 3v10a3 3 0 003 3h10a3 3 0 003-3V7a3 3 0 00-3-3H7zm5 3a5 5 0 110 10 5 5 0 010-10zm6.5-.75a1.25 1.25 0 110 2.5 1.25 1.25 0 010-2.5zM12 9a3 3 0 100 6 3 3 0 000-6z" />
                        </svg>
                    </a>
                    <a href="https://wa.me/5599999999999" target="_blank" rel="noopener noreferrer"
                        class="w-12 h-12 grid place-items-center rounded-lg border border-gray-700 dark:border-gray-300 hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-black transition-all duration-300">
                        <span class="sr-only">WhatsApp</span>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                            class="w-6 h-6">
                            <path
                                d="M20.52 3.48A11.5 11.5 0 003.45 20.55L2 22l1.52-.4a11.5 11.5 0 0014.95-14.95L22 2l-1.48 1.48zM6.5 19.1l-.93.24.25-.9.4-1.48-.1-.15a9.5 9.5 0 111.55 1.55l-.15-.1-1.02.84zm12.2-6.85A7.75 7.75 0 016.83 18.1l.23-.9.14-.51a.75.75 0 01.24-.39l.53-.47c.15-.14.37-.17.56-.09.94.41 2.02.64 3.18.64a7.75 7.75 0 007.03-10.68.57.57 0 00-.09-.18l-.5-.53a.75.75 0 00-.39-.24l-.51-.14-.9-.23A7.75 7.75 0 0118.7 12.25z" />
                        </svg>
                    </a>
                </div>
            </div>

        </section>

        <!-- seção de portfólio removida a pedido -->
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
