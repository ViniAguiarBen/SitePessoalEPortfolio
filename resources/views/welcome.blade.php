<!DOCTYPE html>
<html lang="pt-br">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Vini Aguiar - Desenvolvedor Full Stack</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />
    <style>
      body {
        font-family: 'Inter', sans-serif;
      }
    </style>
  </head>
  <body class="bg-white text-black dark:bg-black dark:text-white">
    <header class="flex justify-between items-center p-6 dark:border-gray-800">
      <h1 class="text-xl font-bold">viniaguiar.com.br</h1>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-16">
      <section class="text-center">
        <h2 class="text-8xl font-semibold">Vini Aguiar</h2>
        <p class="text-3xl mt-4 font-light">Desenvolvedor Full Stack</p>
        <a href="#curriculo" class="inline-block mt-6 px-6 py-2 border border-black dark:border-white rounded hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-black">Ver Currículo</a>
      </section>

      <section id="sobre" class="mt-12 rounded grid md:grid-cols-4 items-center">
        <div class="rounded-xl border border-white h-full p-8 text-center">
            <div class="w-32 h-32 flex overflow-hidden justify-center mx-auto bg-gray-100 rounded-full dark:bg-gray-600"></div>
            <h3 class="text-2xl font-semibold mt-2 mb-2">Vinicius de Aguiar Benvinda</h3>
            <p>Amo música, programação e um bom café.</p>
        </div>
        <div class="rounded-xl border-t border-r border-b border-white col-span-2 h-full mr-2 p-8 text-start">
            <h3 class="text-2xl font-semibold mb-4">Sobre Mim</h3>
            <p>Amo dev Junior especializado em Laravel, APIs, AI e Flutter. Curto música, acsto e música.</p>
        </div>
        <div class="rounded-xl border border-white ml-2 h-full p-8 text-start">
            <h3 class="text-2xl font-semibold mb-4">Currículo</h3>
            <p class="text-lg">Experiência</p>
            <hr class="my-1">
            <p class="text-lg">Habilidades</p>
            <hr class="my-1">
            <p class="text-lg">Formação</p>
            <a href="#curriculo" class="inline-block mt-6 px-6 py-2 w-full text-center border border-black dark:border-white rounded-lg hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-black">Baixar Currículo</a>
            <div class="grid grid-cols-4 gap-2 mt-4">
                <div class="border border-white text-center p-5 rounded">

                </div>
                <div class="border border-white text-center p-5 rounded">

                </div>
                <div class="border border-white text-center p-5 rounded">

                </div>
                <div class="border border-white text-center p-5 rounded">

                </div>
            </div>
        </div>
      </section>

      <section id="projetos" class="mt-24">
        <h3 class="text-2xl font-semibold mb-6">Projetos</h3>
        <div class="grid md:grid-cols-3 gap-4">
          <div class="border p-4 rounded">
            <h4 class="font-bold">Sistema de Gestão</h4>
            <span class="text-sm text-gray-500">Laravel</span>
          </div>
          <div class="border p-4 rounded">
            <h4 class="font-bold">Aplicativo de Tarefas</h4>
            <span class="text-sm text-gray-500">Flutter</span>
          </div>
          <div class="border p-4 rounded">
            <h4 class="font-bold">API de Machine Learning</h4>
            <span class="text-sm text-gray-500">Python, API</span>
          </div>
        </div>
      </section>

      <section id="contato" class="mt-24">
        <h3 class="text-2xl font-semibold mb-4">Contato</h3>
        <div class="flex space-x-4">
          <a href="mailto:viniciusaguiarbenvinda@gmail.com" class="hover:underline">Email</a>
          <a href="https://github.com/" class="hover:underline">GitHub</a>
          <a href="https://linkedin.com/" class="hover:underline">LinkedIn</a>
          <a href="tel:+5561991464831" class="hover:underline">Telefone</a>
        </div>
      </section>
    </main>
  </body>
</html>
