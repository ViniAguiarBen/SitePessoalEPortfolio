<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta name="description"
          content="Portfólio de Vini Aguiar - Desenvolvedor Full Stack com experiência em Laravel, APIs e infraestrutura em nuvem.">
    <meta property="og:title" content="Vini Aguiar - Desenvolvedor Full Stack">
    <meta property="og:description" content="Portfólio pessoal e profissional de Vini Aguiar.">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="pt_BR">

    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>

    <title>Vini Aguiar - Desenvolvedor Full Stack</title>

    <link rel="icon" type="image/svg+xml" href="{{asset('imgs/logo.svg')}}">

    <link rel="preconnect" href="https://fonts.googleapis.com" fetchpriority="high">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" as="style">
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
            z-index: -10; /* Bem lá atrás */
        }
    </style>
</head>
<body class="bg-white text-black dark:bg-black dark:text-white font-sans transition-colors duration-700" id="main-body">

<header class="flex flex-col sm:flex-row justify-between items-center p-6 gap-4 sm:gap-0">
    <img src="{{ asset('imgs/logo_texto.svg') }}" alt="Logo Vini Aguiar"
         class="motion-logo max-w-40 ml-6 duration-700 dark:invert"
         style="transform: translateY(-200px); opacity: 0;" loading="lazy"/>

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
        <button id="toggle-theme"
                aria-label="Alternar entre tema claro e escuro"
                class="p-2 rounded-full border border-gray-700 dark:border-gray-700 hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-black transition-all duration-500 cursor-pointer">
            <span id="theme-icon" class="transition-transform duration-700 ease-in-out">
                <!-- SVG será preenchido via JS -->
            </span>
        </button>
    </div>
</header>

<main class="max-w-6xl mx-auto px-6 py-4 lg:py-10">
    <section class="text-center">
        <h2 class="text-4xl sm:text-6xl md:text-8xl font-semibold" id="nome" data-motion="transition:fade">Vini Aguiar</h2>
        <p class="text-lg md:text-3xl mt-4 lg:mt-6 font-light" id="cargo">Desenvolvedor Full Stack</p>
    </section>

    <section id="sobre"
             class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-0 items-center text-center md:text-start">

        <div
            id="card-bio"
            class="motion-card mx-auto w-full md:w-auto rounded-xl border border-gray-700 dark:border-gray-300 h-full p-8 text-center backdrop-blur-sm">
            <div class="photo w-32 h-32 mx-auto rounded-full overflow-hidden">
                <img src="{{asset('imgs/vini.webp')}}" alt="Foto de Vinicius de Aguiar Benvinda"
                     class="object-cover w-full h-full" loading="lazy"/>
            </div>
            <h3 class="text-2xl font-semibold mt-2 mb-2">Vinicius de Aguiar Benvinda</h3>
            <p>Amo música, programação e um bom café.</p>
        </div>

        <div
            id="card-sobre"
            class="motion-card mx-auto w-full md:w-auto rounded-xl border border-gray-700 lg:border-l-0 dark:border-gray-300 lg:col-span-2 h-full lg:mr-2 p-8 text-start flex flex-col backdrop-blur-sm">
            <h3 class="text-2xl font-semibold mb-4">Sobre Mim</h3>
            <p class="mb-3">
                Sou desenvolvedor Full Stack com foco em resolver problemas com código limpo, soluções escaláveis e
                entregas eficientes. Tenho mais de 6 anos de experiência com Laravel, Flutter, n8n e APIs como OpenAI e
                Asaas.
            </p>
            <p class="mb-3">
                Trabalho com sistemas web, automações e apps sob demanda. Também atuo com infraestrutura usando Docker e
                servidores Linux.
            </p>
            <p>
                Curto transformar ideias em soluções reais, com agilidade, responsabilidade e paixão por tecnologia.
            </p>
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
