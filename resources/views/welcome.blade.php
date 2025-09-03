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

    <main class="max-w-6xl mx-auto px-6 py-2 lg:py-6">
        <section class="text-center">
            <h2 class="text-4xl sm:text-6xl md:text-8xl font-semibold" id="nome" data-motion="transition:fade">Vini
                Aguiar</h2>
            <p class="text-lg md:text-3xl mt-2 lg:mt-4 font-light" id="cargo">Desenvolvedor Full Stack</p>
        </section>

        <section id="sobre"
            class="mt-8 grid grid-cols-1 md:grid-cols-4 gap-6 lg:gap-0 items-center text-center md:text-start">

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
                <h3 class="hidden lg:block text-2xl font-semibold">Arcade</h3>
                <h1 class="hidden lg:block text-sm font-semibold mb-3">Use as setas do teclado</h1>
                <div
                    class="relative h-36 md:h-40 rounded-lg border border-dashed border-gray-700 dark:border-gray-300 overflow-hidden hidden lg:block">
                    <canvas id="mini-game" class="absolute inset-0 w-full h-full"></canvas>
                </div>
                <div class=" hidden lg:block mt-4 border-t border-gray-700 dark:border-gray-300"></div>
                <h4 class="lg:mt-3 mb-2 text-sm font-semibold tracking-wide uppercase opacity-80">Contatos - Projetos</h4>
                <div class="flex items-center gap-3">
                    <a href="https://github.com/ViniciusAguiarBenvinda" target="_blank" rel="noopener noreferrer"
                        class="w-12 h-12 grid place-items-center rounded-lg border border-gray-700 dark:border-gray-300 hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-black">
                        <span class="sr-only">GitHub</span>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                            <path
                                d="M12 2C6.48 2 2 6.58 2 12.26c0 4.52 2.87 8.35 6.84 9.7.5.1.68-.22.68-.48 0-.24-.01-.87-.01-1.71-2.78.62-3.37-1.36-3.37-1.36-.45-1.18-1.12-1.49-1.12-1.49-.92-.64.07-.63.07-.63 1.02.07 1.56 1.07 1.56 1.07.9 1.57 2.36 1.12 2.94.86.09-.67.35-1.12.63-1.38-2.22-.26-4.56-1.14-4.56-5.08 0-1.12.39-2.03 1.03-2.75-.1-.26-.45-1.3.1-2.7 0 0 .84-.27 2.75 1.05.8-.23 1.66-.34 2.52-.34s1.72.11 2.52.34c1.9-1.32 2.75-1.05 2.75-1.05.55 1.4.2 2.44.1 2.7.64.72 1.03 1.63 1.03 2.75 0 3.95-2.34 4.82-4.57 5.08.36.32.68.94.68 1.9 0 1.37-.01 2.47-.01 2.81 0 .27.18.59.69.48A10.04 10.04 0 0022 12.26C22 6.58 17.52 2 12 2z" />
                        </svg>
                    </a>
                    <a href="https://www.linkedin.com/in/vinicius-aguiar000" target="_blank" rel="noopener noreferrer"
                        class="w-12 h-12 grid place-items-center rounded-lg border border-gray-700 dark:border-gray-300 hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-black">
                        <span class="sr-only">LinkedIn</span>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                            <path
                                d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.44-2.14 2.94v5.67H9.34V9h3.42v1.56h.05c.48-.91 1.64-1.86 3.38-1.86 3.62 0 4.29 2.38 4.29 5.48v6.27zM5.34 7.44a2.07 2.07 0 110-4.14 2.07 2.07 0 010 4.14zM7.12 20.45H3.56V9h3.56v11.45z" />
                        </svg>
                    </a>
                    <a href="https://instagram.com/_.viniaguiar" target="_blank" rel="noopener noreferrer"
                        class="w-12 h-12 grid place-items-center rounded-lg border border-gray-700 dark:border-gray-300 hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-black">
                        <span class="sr-only">Instagram</span>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                            class="w-6 h-6" viewBox="0 0 16 16">
                            <path
                                d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.9 3.9 0 0 0-1.417.923A3.9 3.9 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.9 3.9 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.9 3.9 0 0 0-.923-1.417A3.9 3.9 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599s.453.546.598.92c.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.5 2.5 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.5 2.5 0 0 1-.92-.598 2.5 2.5 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233s.008-2.388.046-3.231c.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92s.546-.453.92-.598c.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92m-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217m0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334" />
                        </svg>
                    </a>
                    <a href="https://wa.me/5561991464831" target="_blank" rel="noopener noreferrer"
                        class="w-12 h-12 grid place-items-center rounded-lg border border-gray-700 dark:border-gray-300 hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-black">
                        <span class="sr-only">WhatsApp</span>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-6 h-6"
                            viewBox="0 0 16 16">
                            <path
                                d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.9 7.9 0 0 0 13.6 2.326zM7.994 14.521a6.6 6.6 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.56 6.56 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592m3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.73.73 0 0 0-.529.247c-.182.198-.691.677-.691 1.654s.71 1.916.81 2.049c.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232" />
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
    <footer class="text-center py-3 text-sm text-gray-500 dark:text-gray-400">
        © 2025 Vinicius de Aguiar Benvinda. Todos os direitos reservados.
    </footer>

</body>

</html>
