<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Vini Aguiar - Desenvolvedor Full Stack</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet"/>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-white text-black dark:bg-black dark:text-white transition-colors duration-700" id="main-body">
<header class="flex justify-between items-center p-6">
    <img src="{{ asset('imgs/logo_vini.png') }}" class="motion-logo max-w-40 ml-6" />
</header>
<main class="max-w-6xl mx-auto px-4 py-10">
    <section class="text-center">
        <h2 class="text-8xl font-semibold" id="nome">Vini Aguiar</h2>
        <p class="text-3xl mt-6 font-light" id="cargo">Desenvolvedor Full Stack</p>
    </section>

    <section id="sobre" class="mt-12 rounded grid md:grid-cols-4 items-center">
        <div class="motion-card rounded-xl border border-black dark:border-white h-full p-8 text-center">
            <div class="photo w-32 h-32 mx-auto rounded-full overflow-hidden">
                <img src="{{asset('imgs/vini.webp')}}" alt="Foto de Vinicius" class="object-cover w-full h-full"/>
            </div>
            <h3 class="text-2xl font-semibold mt-2 mb-2">Vinicius de Aguiar Benvinda</h3>
            <p>Amo música, programação e um bom café.</p>
        </div>
        <div
            class="motion-card rounded-xl border-t border-r border-b border-black dark:border-white col-span-2 h-full mr-2 p-8 text-start flex flex-col">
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
        <div class="motion-card rounded-xl border border-black dark:border-white ml-2 h-full p-8 text-start flex flex-col justify-between">
            <h3 class="text-2xl font-semibold mb-4">Currículo</h3>
            <p class="text-lg">Experiência</p>
            <hr class="my-1">
            <p class="text-lg">Habilidades</p>
            <hr class="my-1">
            <p class="text-lg">Formação</p>
            <a href="#curriculo"
               class="inline-block mt-6 px-6 py-2 w-full text-center border border-black dark:border-white rounded-lg hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-black">Baixar
                Currículo</a>
            <div class="grid grid-cols-4 gap-2 mt-4">
                <div class="social-icon border border-black dark:border-white text-center p-5 rounded">

                </div>
                <div class="social-icon border border-black dark:border-white text-center p-5 rounded">

                </div>
                <div class="social-icon border border-black dark:border-white text-center p-5 rounded">

                </div>
                <div class="social-icon border border-black dark:border-white text-center p-5 rounded">

                </div>
            </div>
        </div>
    </section>
</main>
</body>
</html>
