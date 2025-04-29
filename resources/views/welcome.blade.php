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
             class="mt-12 grid grid-cols-1 md:grid-cols-4 gap-6 lg:gap-0 items-center text-center md:text-start">

        <div
            id="card-bio"
            class="motion-card mx-auto w-full md:w-auto rounded-xl border border-gray-700 dark:border-gray-300 h-full p-8 text-center lg:backdrop-blur-sm">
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

        <div
            id="card-curriculo"
            class="motion-card mx-auto w-full md:w-auto rounded-xl border border-gray-700 dark:border-gray-300 lg:ml-2 h-full p-8 text-start flex flex-col justify-between backdrop-blur-sm">
            <h3 class="text-2xl font-semibold mb-4">Currículo</h3>
            <p class="text-lg">Experiência</p>
            <hr class="my-1">
            <p class="text-lg">Habilidades</p>
            <hr class="my-1">
            <p class="text-lg">Formação</p>

            <button
                class="flex mt-6 w-full text-center text-sm md:text-base border border-black dark:border-white rounded-lg hover:scale-105 hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-black transition-all">
                <a href="{{asset('files/Currículo_Vinicius_de_Aguiar_Benvinda.pdf')}}" target="_blank"
                   class="w-full h-full px-6 py-2 rounded-lg">Ver Currículo</a>
            </button>

            <div class="grid grid-cols-4 gap-2 mt-4">
                <a
                    href="https://github.com/ViniciusAguiarBenvinda" target="_blank"
                    role="button"
                    aria-label="Acessar GitHub"
                    class="social-icon border border-gray-700 dark:border-gray-300 text-center p-2 rounded cursor-pointer">
                    <svg class="w-6 h-6 text-gray-700 dark:text-white mx-auto" aria-hidden="true"
                         xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                         viewBox="0 0 24 24">
                        <path fill-rule="evenodd"
                              d="M12.006 2a9.847 9.847 0 0 0-6.484 2.44 10.32 10.32 0 0 0-3.393 6.17 10.48 10.48 0 0 0 1.317 6.955 10.045 10.045 0 0 0 5.4 4.418c.504.095.683-.223.683-.494 0-.245-.01-1.052-.014-1.908-2.78.62-3.366-1.21-3.366-1.21a2.711 2.711 0 0 0-1.11-1.5c-.907-.637.07-.621.07-.621.317.044.62.163.885.346.266.183.487.426.647.71.135.253.318.476.538.655a2.079 2.079 0 0 0 2.37.196c.045-.52.27-1.006.635-1.37-2.219-.259-4.554-1.138-4.554-5.07a4.022 4.022 0 0 1 1.031-2.75 3.77 3.77 0 0 1 .096-2.713s.839-.275 2.749 1.05a9.26 9.26 0 0 1 5.004 0c1.906-1.325 2.74-1.05 2.74-1.05.37.858.406 1.828.101 2.713a4.017 4.017 0 0 1 1.029 2.75c0 3.939-2.339 4.805-4.564 5.058a2.471 2.471 0 0 1 .679 1.897c0 1.372-.012 2.477-.012 2.814 0 .272.18.592.687.492a10.05 10.05 0 0 0 5.388-4.421 10.473 10.473 0 0 0 1.313-6.948 10.32 10.32 0 0 0-3.39-6.165A9.847 9.847 0 0 0 12.007 2Z"
                              clip-rule="evenodd"/>
                    </svg>
                </a>
                <a
                    href="https://www.linkedin.com/in/vinicius-aguiar000/" target="_blank"
                    role="button"
                    aria-label="Acessar LinkedIn"
                    class="social-icon border border-gray-700 dark:border-gray-300 text-center p-2 rounded cursor-pointer">
                    <svg class="w-6 h-6 text-gray-700 dark:text-white mx-auto" aria-hidden="true"
                         xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                         viewBox="0 0 24 24">
                        <path fill-rule="evenodd"
                              d="M12.51 8.796v1.697a3.738 3.738 0 0 1 3.288-1.684c3.455 0 4.202 2.16 4.202 4.97V19.5h-3.2v-5.072c0-1.21-.244-2.766-2.128-2.766-1.827 0-2.139 1.317-2.139 2.676V19.5h-3.19V8.796h3.168ZM7.2 6.106a1.61 1.61 0 0 1-.988 1.483 1.595 1.595 0 0 1-1.743-.348A1.607 1.607 0 0 1 5.6 4.5a1.601 1.601 0 0 1 1.6 1.606Z"
                              clip-rule="evenodd"/>
                        <path d="M7.2 8.809H4V19.5h3.2V8.809Z"/>
                    </svg>
                </a>
                <a
                    href="https://www.instagram.com/_.viniaguiar/" target="_blank"
                    role="button"
                    aria-label="Acessar Instagram"
                    class="social-icon border border-gray-700 dark:border-gray-300 text-center p-2 rounded cursor-pointer">
                    <svg class="w-6 h-6 text-gray-700 dark:text-white mx-auto" aria-hidden="true"
                         xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path fill="currentColor" fill-rule="evenodd"
                              d="M3 8a5 5 0 0 1 5-5h8a5 5 0 0 1 5 5v8a5 5 0 0 1-5 5H8a5 5 0 0 1-5-5V8Zm5-3a3 3 0 0 0-3 3v8a3 3 0 0 0 3 3h8a3 3 0 0 0 3-3V8a3 3 0 0 0-3-3H8Zm7.597 2.214a1 1 0 0 1 1-1h.01a1 1 0 1 1 0 2h-.01a1 1 0 0 1-1-1ZM12 9a3 3 0 1 0 0 6 3 3 0 0 0 0-6Zm-5 3a5 5 0 1 1 10 0 5 5 0 0 1-10 0Z"
                              clip-rule="evenodd"/>
                    </svg>
                </a>
                <a
                    href="https://api.whatsapp.com/send?phone=5561991464831&text=Ol%C3%A1%2C%20vi%20seu%20site%20dev%20e%20achei%20muito%20interessante!"
                    target="_blank"
                    role="button"
                    aria-label="Acessar WhatsApp"
                    class="social-icon border border-gray-700 dark:border-gray-300 text-center p-2 rounded cursor-pointer">
                    <svg class="w-6 h-6 text-gray-700 dark:text-white mx-auto" aria-hidden="true"
                         xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path fill="currentColor" fill-rule="evenodd"
                              d="M12 4a8 8 0 0 0-6.895 12.06l.569.718-.697 2.359 2.32-.648.379.243A8 8 0 1 0 12 4ZM2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10a9.96 9.96 0 0 1-5.016-1.347l-4.948 1.382 1.426-4.829-.006-.007-.033-.055A9.958 9.958 0 0 1 2 12Z"
                              clip-rule="evenodd"/>
                        <path fill="currentColor"
                              d="M16.735 13.492c-.038-.018-1.497-.736-1.756-.83a1.008 1.008 0 0 0-.34-.075c-.196 0-.362.098-.49.291-.146.217-.587.732-.723.886-.018.02-.042.045-.057.045-.013 0-.239-.093-.307-.123-1.564-.68-2.751-2.313-2.914-2.589-.023-.04-.024-.057-.024-.057.005-.021.058-.074.085-.101.08-.079.166-.182.249-.283l.117-.14c.121-.14.175-.25.237-.375l.033-.066a.68.68 0 0 0-.02-.64c-.034-.069-.65-1.555-.715-1.711-.158-.377-.366-.552-.655-.552-.027 0 0 0-.112.005-.137.005-.883.104-1.213.311-.35.22-.94.924-.94 2.16 0 1.112.705 2.162 1.008 2.561l.041.06c1.161 1.695 2.608 2.951 4.074 3.537 1.412.564 2.081.63 2.461.63.16 0 .288-.013.4-.024l.072-.007c.488-.043 1.56-.599 1.804-1.276.192-.534.243-1.117.115-1.329-.088-.144-.239-.216-.43-.308Z"/>
                    </svg>
                </a>
            </div>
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
